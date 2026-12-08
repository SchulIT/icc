<?php

namespace App\Exam\Form;

use App\Common\Form\Collection\TextCollectionEntryType;
use App\Common\Form\Type\MarkdownType;
use App\Exam\Entity\PageOrientation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class ExamPrintTemplateType extends AbstractType {
    public function buildForm(FormBuilderInterface $builder, array $options): void {
        $builder
            ->add('name', TextType::class, [
                'label' => 'label.name'
            ])
            ->add('information', MarkdownType::class, [
                'label' => 'label.content',
                'required' => false
            ])
            ->add('orientation', EnumType::class, [
                'class' => PageOrientation::class,
                'label' => 'admin.exams.print_templates.page_orientation.label'
            ])
            ->add('columns', CollectionType::class, [
                'entry_type' => TextCollectionEntryType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'required' => false
            ]);
    }
}
