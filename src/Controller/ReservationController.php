<?php
namespace App\Controller;

use App\Entity\Car;
use App\Entity\Reservation;
use App\Form\ReservationType;
use Doctrine\ORM\EntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Repository\ReservationRepository;
class ReservationController extends AbstractController
{
    #[Route('/car/reserve/{id}', name: 'reserve_car')]
    public function reserve(Request $request, Car $car, ManagerRegistry $doctrine): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $reservation = new Reservation();
        $reservation->setCar($car);
        $reservation->setUser($this->getUser());
        $reservation->setStatus('pending');
        $reservation->setCreatedAt(new \DateTime());

        $form = $this->createForm(ReservationType::class, $reservation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $start = $reservation->getStartDate();
            $end = $reservation->getEndDate();

            if ($start >= $end) {
                $this->addFlash('error', 'End date must be after start date.');
                return $this->redirectToRoute('reserve_car', ['id' => $car->getId()]);
            }

            $repo = $doctrine->getRepository(Reservation::class);
            assert($repo instanceof EntityRepository);
            $overlap = $repo->createQueryBuilder('r')
                ->where('r.car = :car')
                ->andWhere('r.status = :status')
                ->andWhere('r.startDate < :end AND r.endDate > :start')
                ->setParameter('car', $car)
                ->setParameter('status', 'approved')
                ->setParameter('start', $start)
                ->setParameter('end', $end)
                ->getQuery()
                ->getOneOrNullResult();

            if ($overlap) {
                $this->addFlash('error', 'This car is already reserved for the selected dates.');
                return $this->redirectToRoute('reserve_car', ['id' => $car->getId()]);
            }


            $days = $start->diff($end)->days;
            $price = $days * $car->getPricePerDay();
            $reservation->setPrice((string) $price);

            $em = $doctrine->getManager();
            $em->persist($reservation);
            $em->flush();

            $this->addFlash('success', 'Reservation request submitted! Waiting for admin approval.');
            return $this->redirectToRoute('cars_show');
        }

        return $this->render('reservation/form.html.twig', [
            'form' => $form->createView(),
            'car' => $car,
        ]);
    }

    #[Route('/my-reservations', name: 'user_reservations')]
    public function myReservations(ManagerRegistry $doctrine): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $user = $this->getUser();
        $reservations = $doctrine->getRepository(Reservation::class)->findBy(
            ['user' => $user],
            ['createdAt' => 'DESC']
        );

        return $this->render('reservation/my_reservations.html.twig', [
            'reservations' => $reservations
        ]);
    }

    #[Route('/my-reservations/{id}/cancel', name: 'user_reservation_cancel')]
    public function cancelReservation(Reservation $reservation, ManagerRegistry $doctrine): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        if ($reservation->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You can only cancel your own reservations.');
        }

        if ($reservation->getStatus() !== 'pending') {
            $this->addFlash('error', 'Only pending reservations can be cancelled.');
            return $this->redirectToRoute('user_reservations');
        }

        $reservation->setStatus('cancelled');
        $doctrine->getManager()->flush();

        $this->addFlash('success', 'Reservation cancelled successfully.');
        return $this->redirectToRoute('user_reservations');
    }
    #[Route('/car/{id}/booked-dates', name: 'car_booked_dates')]
public function getBookedDates(Car $car, ReservationRepository $repo): JsonResponse
{
    $approved = $repo->findBy(['car' => $car, 'status' => 'approved']);
    
    $ranges = [];
    foreach ($approved as $reservation) {
        $ranges[] = [
            'from' => $reservation->getStartDate()->format('Y-m-d'),
            'to'   => $reservation->getEndDate()->format('Y-m-d'),
        ];
    }
    
    return $this->json($ranges);
}
}
