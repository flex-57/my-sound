<?php

namespace App\Form;

use App\Entity\Sound;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotNull;

class SoundType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Titre'])
            ->add('soundFile', FileType::class, [
                'label' => 'Fichier audio (MP3 ou WAV)',
                'mapped' => false,
                'constraints' => [
                    new NotNull(['message' => 'Le fichier audio est obligatoire.']),
                    new File([
                        'maxSize' => '500M',
                        'mimeTypes' => ['audio/mpeg', 'audio/wav', 'audio/wave', 'audio/x-wav'],
                        'mimeTypesMessage' => 'Seuls les formats MP3 et WAV sont acceptés.',
                        'maxSizeMessage' => 'Le fichier ne peut pas dépasser 500 Mo.',
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Sound::class]);
    }
}
