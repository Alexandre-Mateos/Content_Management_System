<?php

namespace App\Form;

use App\Entity\MaintenanceTemplate;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotNull;

class MaintenanceTemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('message')
            ->add('image', FileType::class, [
                'mapped' => false,
                'constraints' => [
                    new Image(maxSize: '2M'),
                    new NotNull(message: "L'image est obligatoire.")
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MaintenanceTemplate::class,
        ]);
    }
}
