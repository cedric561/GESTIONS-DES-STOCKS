<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RapportController extends Controller
{
    /**
     * Display the reports dashboard.
     */
    public function index()
    {
        return view('rapports.index');
    }

    /**
     * Sales report.
     */
    public function ventes(Request $request)
    {
        // TODO: Implement sales report with filters, charts, export
        return view('rapports.ventes');
    }

    /**
     * Stock report.
     */
    public function stock(Request $request)
    {
        // TODO: Implement stock report
        return view('rapports.stock');
    }

    /**
     * Purchases report.
     */
    public function achats(Request $request)
    {
        // TODO: Implement purchases report
        return view('rapports.achats');
    }

    /**
     * Cash register report.
     */
    public function caisse(Request $request)
    {
        // TODO: Implement cash register report
        return view('rapports.caisse');
    }

    /**
     * Expenses report.
     */
    public function depenses(Request $request)
    {
        // TODO: Implement expenses report
        return view('rapports.depenses');
    }

    /**
     * Client credits report.
     */
    public function creditsClients(Request $request)
    {
        // TODO: Implement client credits report
        return view('rapports.credits-clients');
    }

    /**
     * Supplier credits report.
     */
    public function creditsFournisseurs(Request $request)
    {
        // TODO: Implement supplier credits report
        return view('rapports.credits-fournisseurs');
    }

    /**
     * Profitability report.
     */
    public function rentabilite(Request $request)
    {
        // TODO: Implement profitability report
        return view('rapports.rentabilite');
    }
}