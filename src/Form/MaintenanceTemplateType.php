<?php

namespace App\Form;

use App\Entity\MaintenanceTemplate;
use PHPUnit\TextUI\XmlConfiguration\Logging\TestDox\Text;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Image;
use Symfony\Component\Validator\Constraints\NotNull;

class MaintenanceTemplateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom du modèle',
            ])
            ->add('message',  TextareaType::class, [
                'label' => 'Message à afficher',
            ])
            ->add('image', FileType::class, [
                'label' => 'Image',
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
