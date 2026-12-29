<?php

namespace App\Service;

use App\Repository\MaintenanceTemplateRepository;
use Twig\Environment;

class MaintenanceTemplateService
{
    public function __construct(
        private readonly Environment $twig,
        private readonly MaintenanceTemplateRepository $maintenanceTemplateRepository,
    )
    {
    }

    public function getMaintenanceIndexData(): array
    {
        $templates = $this->maintenanceTemplateRepository->findAll();

        return array_map(function ($template) {
            return new IndexDataDTO(
                $template->getId(),
                $template->getName(),
                $this->twig->render('components/maintenance_page.html.twig', [
                    'template' => $template,
                ])
            );
        }, $templates);
    }
}
