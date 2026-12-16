<?php

namespace App\Form;

use App\Entity\Category;
use App\Entity\Product;
use App\Repository\CategoryRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Validator\Constraints\File;


class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $product = $options['data'] ?? null;

        $builder
            ->add('name', null, [
                'label' => 'Nom',
            ])
            ->add('description', null, [
                'label' => 'Description',
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'Image du produit',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ],
                        'maxSizeMessage' => 'L’image ne peut pas dépasser 2 Mo.',
                        'mimeTypesMessage' => 'Veuillez envoyer une image JPG, PNG ou WEBP.',
                    ]),
                ],
                'attr' => [
                    'accept' => 'image/jpeg,image/png,image/webp',
                ],
            ])
            ->add('pricePerDay', MoneyType::class, [
                'label' => 'Prix par jour',
                'currency' => 'EUR',
            ])
            ->add('cautionAmount', MoneyType::class, [
                'label' => 'Montant de la caution',
                'currency' => 'EUR',
            ])
            ->add('quantityTotal', null, [
                'label' => 'Quantité disponible',
            ])
            ->add('isDisabled', null, [
                'label' => 'Désactivé',
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'placeholder' => 'Choisir une catégorie',
                'query_builder' => function (CategoryRepository $er) use ($product) {

                    $qb = $er->createQueryBuilder('c')
                        ->orderBy('c.name', 'ASC');

                    if ($product && $product->getCategory()) {
                        $qb
                            ->where('c.isDisabled = :disabled')
                            ->orWhere('c = :currentCategory')
                            ->setParameter('disabled', false)
                            ->setParameter('currentCategory', $product->getCategory());
                    } else {
                        $qb
                            ->where('c.isDisabled = :disabled')
                            ->setParameter('disabled', false);
                    }

                    return $qb;
                },
                'label' => 'Catégorie',
            ])
            ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
        ]);
    }
}
