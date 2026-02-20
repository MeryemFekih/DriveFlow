<?php

namespace App\Controller;

use App\Entity\Car;
use App\Form\CarType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\Persistence\ManagerRegistry;

class CarController extends AbstractController
{
    #[Route('/car/new', name: 'car_new')]
    public function new(Request $request,ManagerRegistry $doctrine): Response
    {
        $car = new Car();
        $form = $this->createForm(CarType::class, $car);

        $form->handleRequest($request);


        if ($form->isSubmitted() && $form->isValid()) {
            
            $em = $doctrine->getManager();
            $em->persist($car);
            $em->flush();

            $this->addFlash('success', 'Great! Your car was added successfully.');
            return $this->redirectToRoute('car_new');
        }

        return $this->render('car/form.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/cars', name: 'cars_show')]
    public function readAll(ManagerRegistry $doctrine): Response
    {
        $repository = $doctrine->getRepository(Car::class);
        $cars = $repository->findAll();

        return $this->render("cars.html.twig", ["cars" => $cars]);
    }


    #[Route('/car/edit/{id}', name: 'edit_car_info')]
public function edit(Request $request,ManagerRegistry $doctrine,car $car): Response
{
   
    $form = $this->createForm(CarType::class, $car);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $doctrine->getManager()->flush();
        $this->addFlash('success', 'Great! Car information updated successfully.');
        return $this->redirectToRoute('cars_show');
    }

    return $this->render('car/form.html.twig', [
        'form' => $form->createView(),
    ]);
}
    #[Route('/car/delete/{id}', name: 'delete_car')]
    public function delete(ManagerRegistry $doctrine, car $car): Response
    {
        $em = $doctrine->getManager();
        $em->remove($car);
        $em->flush();

        $this->addFlash('success', 'Car deleted successfully.');
        return $this->redirectToRoute('cars_show');

    }
}

