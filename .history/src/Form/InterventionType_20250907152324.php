<?php

namespace App\Form;

use App\Entity\Intervention;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InterventionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('reference', TextType::class)
            ->add('nom_client', TextType::class)
            ->add('prenom_client', TextType::class)
            ->add('adresse_client', TextType::class)
            ->add('telephone_client', TextType::class)
            ->add('email_client', TextType::class)
            ->add('description', TextareaType::class)
            ->add('date_intervention', DateTimeType::class, [
                'widget' => 'single_text',
            ])
            ->add('etat', TextType::class)
            ->add('technicien', TextType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Intervention::class,
        ]);
    }
}