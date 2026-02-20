<?php

namespace App\Form;

use App\Entity\Car;
use Symfony\Component\DependencyInjection\ParameterBag\EnvPlaceholderParameterBag;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ColorType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class CarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add("brand", TextType::class, ['attr' => ['placeholder' => 'Bayerische Motoren Werke']])
            ->add("model", TextType::class, ['attr' => ['placeholder' => 'Whatever model you want']])
            ->add("picture", TextType::class, ['attr' => ['placeholder' => 'put here the picture url of the car']])

            ->add('year', ChoiceType::class, [
                'label' => 'Select Year',
                'choices' => array_combine(
                    range(date('Y'), 1900),
                    range(date('Y'), 1900)
                ),
            ])
                ->add('pricePerDay', IntegerType::class, [
                'label' => 'Price per day (€)',
                'attr' => ['min' => 0]
            ])
            ->add("color", ColorType::class, ['label' => 'Choose Your Car Color'])
            ->add('fuelType', ChoiceType::class, [
                'label' => 'Fuel Type',
                'choices' => [
                    'Gasoline' => 'gasoline',
                    'Diesel' => 'diesel',
                    'Electric' => 'electric',
                ],
                'placeholder' => 'Choose a fuel type',
                'required' => true,
            ])
            ->add("description", TextareaType::class, [
                'attr' => ['placeholder' => 'Enter car description here', 'rows' => 4],
                'label' => 'Car description'
            ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            "data_class" => Car::class
        ]);
    }
}
