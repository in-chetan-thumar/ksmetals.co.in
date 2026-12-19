<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class InvestorController extends Controller
{
    /**
     * Display the Financial Report page (Investors > Financial Report).
     *
     * Each report links to a PDF inside public/. The link is only shown
     * when the PDF file actually exists, so a missing file never
     * produces a broken link.
     *
     * @return \Illuminate\Http\Response
     */
    public function financialReports()
    {
        $reports = [
            [
                'title' => 'Financial Report FY25-26',
                'file'  => 'assets/frontend/documents/MGT7A_AC8335375_KS METAL_2526_ for weblink.pdf',
            ],
        ];

        foreach ($reports as $key => $report) {
            $reports[$key]['available'] = is_file(public_path($report['file']));
            $encodedPath = implode('/', array_map('rawurlencode', explode('/', $report['file'])));
            $reports[$key]['url'] = asset($encodedPath);
        }

        return view('frontend.financial-reports', compact('reports'));
    }
}
