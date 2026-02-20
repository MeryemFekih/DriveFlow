<?php
namespace App\Entity;


use App\Entity\Car;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;




#[ORM\Entity]
class Competition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?string $name = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $date ;

    #[ORM\Column]
    private ?string $driver = null;

    #[ORM\OneToMany(targetEntity: Car::class, mappedBy: 'competition')]
    private $car = null;

    public function getId()
    {
        return $this->id;
    }

    
    public function getName()
    {
        return $this->name;
    }

    
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    
    public function getCar()
    {
        return $this->car;
    }

   
    public function getDriver()
    {
        return $this->driver;
    }

    
    public function setDriver($driver)
    {
        $this->driver = $driver;

        return $this;
    }

    public function getDate()
    {
        return $this->date;
    }

    
    public function setDate($date)
    {
        $this->date = $date;

        return $this;
    }
    public function __construct()
    {
        $this->car = new ArrayCollection();
    }
}
    
