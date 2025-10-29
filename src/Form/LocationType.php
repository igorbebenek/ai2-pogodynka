<?php

namespace App\Form;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use App\Entity\Location;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;


class LocationType extends AbstractType

{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('city', null, [
                'attr' => ['placeholder' => 'Enter city name'],
            ])
            ->add('country', ChoiceType::class, [
                'choices' => [
                    'United States' => 'US',
                    'Canada' => 'CA',
                    'United Kingdom' => 'UK',
                    'Australia' => 'AU',
                    'Germany' => 'DE',
                    'France' => 'FR',
                    'India' => 'IN',
                    'Poland' => 'PL',
                ],
                'placeholder' => 'Select a country',
            ])
            ->add('latitude', TextType::class, [
                'attr' => ['placeholder' => 'Enter latitude'],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Latitude is required.']),
                    new Assert\Regex([
                        'pattern' => '/^[+-]?\d+(\.\d+)?$/',
                        'message' => 'Use plain number (no scientific notation).',
                    ]),
                    new Assert\Range([
                        'min' => -90,
                        'max' => 90,
                        'notInRangeMessage' => 'Latitude must be between -90 and 90.',
                    ]),
                ],
            ])
            ->add('longitude', TextType::class, [
                'attr' => ['placeholder' => 'Enter longitude'],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Longitude is required.']),
                    new Assert\Regex([
                        'pattern' => '/^[+-]?\d+(\.\d+)?$/',
                        'message' => 'Use plain number (no scientific notation).',
                    ]),
                    new Assert\Range([
                        'min' => -180,
                        'max' => 180,
                        'notInRangeMessage' => 'Longitude must be between -180 and 180.',
                    ]),
                ],
            ]);

    }


    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Location::class,
        ]);
    }
}
