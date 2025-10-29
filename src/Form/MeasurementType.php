<?php

namespace App\Form;

use App\Entity\Location;
use App\Entity\Measurement;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class MeasurementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('date', DateType::class, [
                'widget' => 'single_text',
            ])
            ->add('celsius', TextType::class, [
                'constraints' => [
                    new Assert\NotBlank(['message' => 'Temperature is required.']),
                    new Assert\Type(['type' => 'numeric', 'message' => 'Temperature must be a number.']),
                    new Assert\Regex([
                        'pattern' => '/^[+-]?\d+$/',
                        'message' => 'Use plain integer (no scientific notation).',
                    ]),
                    new Assert\Range([
                        'min' => -50,
                        'max' => 50,
                        'notInRangeMessage' => 'Temperature must be between -50 and 50°C.',
                    ]),
                ],
            ])
            ->add('location', EntityType::class, [
                'class' => Location::class,
                'choice_label' => 'id',
                'constraints' => [
                    new Assert\NotNull(['message' => 'Location must be selected.']),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Measurement::class,
        ]);
    }
}
