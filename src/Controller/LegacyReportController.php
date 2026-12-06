<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\LegacyBoxOfficeService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LegacyReportController extends AbstractController
{
    #[Route('/legacy/rapport', name: 'app_legacy_report', methods: ['GET'])]
    public function index(LegacyBoxOfficeService $boxOffice): Response
    {
        $samplePrice = 12.0;

        return $this->render('legacy_report/index.html.twig', [
            'badge_standard' => $boxOffice->formatBadge(null),
            'badge_vip' => $boxOffice->formatBadge('vip'),
            'average_sample' => $boxOffice->calculateAverageRating([5, null, 4]),
            'average_empty' => $boxOffice->calculateAverageRating([]),
            'price_senior' => $boxOffice->calculateTicketPrice($samplePrice, 65, false),
            'price_young_sub' => $boxOffice->calculateTicketPrice($samplePrice, 16, true),
        ]);
    }
}