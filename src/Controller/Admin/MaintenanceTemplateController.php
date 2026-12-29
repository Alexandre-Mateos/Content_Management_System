<?php

namespace App\Controller\Admin;

use App\Entity\MaintenanceTemplate;
use App\Form\MaintenanceTemplateType;
use App\Repository\MaintenanceTemplateRepository;
use App\Service\MaintenanceTemplateService;
use App\Service\MediaService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/maintenance-templates/', name: 'app_maintenance_template')]
final class MaintenanceTemplateController extends AbstractController
{
    public function __construct(
        private readonly MediaService                  $mediaService,
        private readonly EntityManagerInterface        $em,
        private readonly MaintenanceTemplateRepository $maintenanceTemplateRepository,
        private readonly MaintenanceTemplateService    $maintenanceService,
    )
    {
    }

    #[Route('', name: '_index')]
    public function index(): Response
    {
        return $this->render('admin/maintenance_template/maintenance_template_index.html.twig', [
            'templateData' => $this->maintenanceService->getMaintenanceIndexData()
        ]);
    }

    #[Route('show-maintenance/{id}', name: '_show')]
    public function showMaintenance(int $id): Response
    {
        $template = $this->maintenanceTemplateRepository->findOneBy(['id' => $id]);
        return $this->render('admin/maintenance_template/maintenance_template_show.html.twig', [
            'template' => $template,
        ]);
    }

    #[Route('add-maintenance', name: '_add')]
    public function addMaintenance(Request $request)
    {
        $template = new MaintenanceTemplate();
        return $this->handleForm($template, $request);
    }

    #[Route('edit-maintenance/{id}', name: '_edit')]
    public function editMaintenance(int $id, Request $request)
    {
        $template = $this->maintenanceTemplateRepository->findOneBy(['id' => $id]);
        return $this->handleForm($template, $request, true);
    }

    public function handleForm(MaintenanceTemplate $template, Request $request, bool $isEdit = false): Response
    {
        $form = $this->createForm(MaintenanceTemplateType::class, $template);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $image = $form->get('image')->getData();

            try {
                $fileName = $this->mediaService->saveFile($image, $this->getParameter('images_directory'));

                $template->setImageName($fileName);
                $this->em->persist($template);
                $this->em->flush();

                return $this->redirectToRoute('app_maintenance_template_index');
            } catch (FileException $exception) {
                $form->get('image')->addError(new FormError("L'image n'a pas pu être enregistrée."));
            }
        }

        return $this->render('admin/maintenance_template/maintenance_template_form.html.twig', [
            'form' => $form,
            'isEdit' => $isEdit,
            'template' => $template,
        ]);
    }

    #[Route('delete-maintenance/{id}', name: '_delete')]
    public function deleteMaintenance(int $id): Response
    {
        $template = $this->maintenanceTemplateRepository->findOneBy(['id' => $id]);

        $this->em->remove($template);
        $this->em->flush();

        return $this->redirectToRoute('app_maintenance_template_index');
    }
}
