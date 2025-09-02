<?php

namespace App\Form;

use App\Entity\InvoiceLine;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InvoiceLineType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => true,
                'attr' => ['rows' => 3],
            ])
            ->add('quantity', IntegerType::class, [
                'label' => 'Quantity',
                'required' => true,
                'attr' => ['min' => 1],
            ])
            ->add('amount', MoneyType::class, [
                'label' => 'Amount',
                'required' => true,
                'currency' => 'USD',
                'scale' => 2,
            ])
            ->add('vatAmount', MoneyType::class, [
                'label' => 'VAT Amount',
                'required' => true,
                'currency' => 'USD',
                'scale' => 2,
            ])
            ->add('totalWithVat', MoneyType::class, [
                'label' => 'Total with VAT',
                'required' => true,
                'currency' => 'USD',
                'scale' => 2,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => InvoiceLine::class,
        ]);
    }
}
