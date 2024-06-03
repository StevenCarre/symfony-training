<?php

namespace App\Form\Type;

use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints as Assert;

class SeanceType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options):void
    {
        $builder
            ->add('debut',DateTimeType::class,[
                'widget'=>'single_text',
                'constraints'=>[
                    new Assert\GreaterThanOrEqual("today"),
                ],
            ])
            ->add('groupe',EntityType::class,[
                'class'=>'App\Entity\Groupe',
                'choice_label'=>'nom',
            ])
        ;
    }

}
