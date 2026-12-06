<?php

declare(strict_types=1);

namespace App\Form;

use App\Entity\Movie;
use App\Entity\WatchlistItem;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<WatchlistItem>
 */
class WatchlistItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('movie', EntityType::class, [
                'class' => Movie::class,
                'choice_label' => 'title',
                'label' => 'Film',
            ])
            ->add('priority', IntegerType::class, [
                'label' => 'Priorité (1 à 5)',
                'attr' => ['min' => 1, 'max' => 5],
            ])
            ->add('note', TextType::class, [
                'label' => 'Note personnelle',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => WatchlistItem::class,
        ]);
    }
}