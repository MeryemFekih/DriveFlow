<?php

namespace App\Entity;

use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity]
class Car
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[Assert\NotBlank(message: "You have to insert the Car Brand Name!")]
    #[Assert\Length(
        max: 30,
        maxMessage: "Car Brand Name must be  max 30 caracters ."
    )]
    #[ORM\Column]
    private string $brand;

    #[Assert\NotBlank(message: "Car Model must be inserted !")]
    #[ORM\Column]
    private string $model;

    #[ORM\Column]
    private int $year;
    
    #[ORM\Column]
    private string $color;

    #[ORM\Column]
    private string $picture;
    

    #[Assert\NotBlank(message: "car description must be inserted !")]
    #[Assert\Length(
        max: 225,
        maxMessage: "Car description must be max 225 caracters ."
    )]

    #[ORM\Column(type: "text")]
    private string $description;

    #[ORM\Column(type: "integer")]
    private int $pricePerDay = 0;

   

    #[ORM\Column(length: 20)]
    private ?string $fuelType = null;


    #[ORM\OneToMany(mappedBy: 'car', targetEntity: Reservation::class)]
    private Collection $reservations;

    public function __construct()
    {
        $this->reservations = new ArrayCollection();
    }

    
    public function getPricePerDay()
    {
        return $this->pricePerDay;
    }
    public function setPricePerDay($pricePerDay)
    {
        $this->pricePerDay = $pricePerDay;
        return $this;
    }


    public function getBrand()
    {
        return $this->brand;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function setYear($year)
    {
        $this->year = $year;
        return $this;
    }

    public function setModel($model)
    {
        $this->model = $model;

        return $this;
    }
    
    public function setBrand($brand)
    {
        $this->brand = $brand;

        return $this;
    }

    
    public function getColor()
    {
        return $this->color;
    }

    
    public function setColor($color)
    {
        $this->color = $color;

        return $this;
    }

    public function getId()
    {
        return $this->id;
    }

    
    public function getDescription()
    {
        return $this->description;
    }
    public function setDescription($description)
    {
        $this->description = $description;

        return $this;
    }
        
    public function getPicture()
    {
        return $this->picture;
    }

    public function setPicture($picture)
    {
        $this->picture = $picture;

        return $this;
    }

     
    public function getFuelType()
    {
        return $this->fuelType;
    }

    
    public function setFuelType($fuelType)
    {
        $this->fuelType = $fuelType;

        return $this;
    }

    
    public function getReservations()
    {
        return $this->reservations;
    }

    
    public function setReservations($reservations)
    {
        $this->reservations = $reservations;

        return $this;
    }

    public function isReserved(): bool
    {
        foreach ($this->reservations as $reservation) {
            if ($reservation->getStatus() === 'approved' && $reservation->getEndDate() > new \DateTime()) {
                return true;
            }
        }
        return false;
    }


}
