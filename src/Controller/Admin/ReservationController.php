<?php

namespace App\Controller\Admin;

use App\Entity\Reservation;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/reservations')]
class ReservationController extends AbstractController
{
    #[Route('/', name: 'admin_reservations')]
    public function index(ManagerRegistry $doctrine): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $reservations = $doctrine->getRepository(Reservation::class)->findBy(['status' => 'pending'], ['createdAt' => 'DESC']);

        return $this->render('admin/reservations.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    #[Route('/approve/{id}', name: 'admin_reservation_approve')]
    public function approve(Reservation $reservation, ManagerRegistry $doctrine): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $reservation->setStatus('approved');
        

        $doctrine->getManager()->flush();

        $this->addFlash('success', 'Reservation approved.');
        return $this->redirectToRoute('admin_reservations');
    }

    #[Route('/reject/{id}', name: 'admin_reservation_reject')]
    public function reject(Reservation $reservation, ManagerRegistry $doctrine): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $reservation->setStatus('rejected');
        $doctrine->getManager()->flush();

        $this->addFlash('success', 'Reservation rejected.');
        return $this->redirectToRoute('admin_reservations');
    }
}
