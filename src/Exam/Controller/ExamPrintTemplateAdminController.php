<?php

namespace App\Exam\Controller;

use App\Exam\Entity\ExamPrintTemplate;
use App\Exam\Form\ExamPrintTemplateType;
use App\Exam\Repository\ExamPrintTemplateRepositoryInterface;
use App\Exam\Repository\ExamRepositoryInterface;
use App\Exam\Settings\ExamSettings;
use App\Exam\Voter\ExamPrintTemplateVoter;
use App\Framework\Repository\PaginationQuery;
use App\Framework\Settings\SettingsManager;
use SchulIT\CommonBundle\Form\ConfirmType;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route(path: '/admin/exam_print_templates')]
#[IsGranted('ROLE_EXAMS_ADMIN')]
class ExamPrintTemplateAdminController extends AbstractController {
    public function __construct(
        private readonly ExamPrintTemplateRepositoryInterface $repository
    ) {

    }

    #[Route('', name: 'admin_print_templates')]
    public function index(
        ExamSettings $examSettings,
        #[MapQueryParameter] int $page = 1,
        #[MapQueryParameter(name: '_token')] string|null $csrfToken = null,
        #[MapQueryParameter(name: 'set_default_template')] string|null $defaultTemplateUuid = null,
    ): Response {
        $templates = $this->repository->findPaginated(new PaginationQuery(page: $page));
        $csrfTokenId = 'default_print_template';

        if(!empty($csrfToken) && $this->isCsrfTokenValid($csrfTokenId, $csrfToken) && $defaultTemplateUuid !== null) {
            $examSettings->setDefaultTemplateUuid($defaultTemplateUuid);
            return $this->redirectToRoute('admin_print_templates');
        }

        return $this->render('admin/exams/print_templates/index.html.twig', [
            'templates' => $templates,
            'defaultTemplateId' => $examSettings->getDefaultTemplateUuid(),
            'csrfTokenId' => $csrfTokenId,
        ]);
    }

    #[Route('/add', name: 'new_exam_print_template')]
    public function add(
        Request $request,
        #[MapQueryParameter(name: 'dup')] string|null $uuidTemplateToDuplicate = null
    ): Response {
        $this->denyAccessUnlessGranted(ExamPrintTemplateVoter::New);

        $template = new ExamPrintTemplate();

        if($uuidTemplateToDuplicate !== null) {
            $templateToDuplicate = $this->repository->findOneByUuid($uuidTemplateToDuplicate);

            if($templateToDuplicate !== null) {
                $template->setOrientation($templateToDuplicate->getOrientation());
                $template->setInformation($templateToDuplicate->getInformation());
                $template->setColumns($templateToDuplicate->getColumns());
            }
        }

        $form = $this->createForm(ExamPrintTemplateType::class, $template);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->repository->persist($template);
            $this->addFlash('success', 'admin.exams.print_templates.add.success');

            return $this->redirectToRoute('admin_print_templates');
        }

        return $this->render('admin/exams/print_templates/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{uuid}/edit', name: 'edit_exam_print_template')]
    public function edit(
        #[MapEntity(mapping: ['uuid' => 'uuid'])] ExamPrintTemplate $template,
        Request $request
    ): Response {
        $this->denyAccessUnlessGranted(ExamPrintTemplateVoter::Edit, $template);

        $form = $this->createForm(ExamPrintTemplateType::class, $template);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->repository->persist($template);
            $this->addFlash('success', 'admin.exams.print_templates.edit.success');

            return $this->redirectToRoute('admin_print_templates');
        }

        return $this->render('admin/exams/print_templates/edit.html.twig', [
            'form' => $form->createView(),
            'template' => $template
        ]);
    }

    #[Route('/{uuid}/remove', name: 'remove_exam_print_template')]
    public function remove(
        #[MapEntity(mapping: ['uuid' => 'uuid'])] ExamPrintTemplate $template,
        Request $request
    ): Response {
        $this->denyAccessUnlessGranted(ExamPrintTemplateVoter::Remove, $template);

        $form = $this->createForm(ConfirmType::class, null, [
            'message' => 'admin.exams.print_templates.remove.confirm',
            'message_parameters' => [
                '%name%' => $template->getName(),
            ]
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->repository->remove($template);
            $this->addFlash('success', 'admin.exams.print_templates.remove.success');
            return $this->redirectToRoute('admin_print_templates');
        }

        return $this->render('admin/exams/print_templates/remove.html.twig', [
            'form' => $form->createView(),
            'template' => $template
        ]);
    }
}
