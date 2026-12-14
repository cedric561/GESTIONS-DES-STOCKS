<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request)
    {
        $boutiqueId = session('boutique_id');

        // Sales today
        $ventesJour = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->whereDate('date_vente', Carbon::today())
            ->sum('total_ttc');

        // Sales this month
        $ventesMois = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->whereBetween('date_vente', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('total_ttc');

        // Stock value
        $valeurStock = DB::table('stocks')
            ->when($boutiqueId, fn($q) => $q->where('stocks.boutique_id', $boutiqueId))
            ->join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->sum(DB::raw('stocks.quantite * produits.prix_achat'));

        // Low stock alerts
        $alertesStock = DB::table('stocks')
            ->when($boutiqueId, fn($q) => $q->where('stocks.boutique_id', $boutiqueId))
            ->join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->whereRaw('stocks.quantite <= produits.seuil_alerte')
            ->count();

        // Pending invoices (draft or awaiting)
        $facturesEnAttente = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->whereIn('statut', ['brouillon', 'en_attente'])
            ->count();

        // Cash register status
        $caisseOuverte = DB::table('caisse_sessions')
            ->join('caisses', 'caisse_sessions.caisse_id', '=', 'caisses.id')
            ->when($boutiqueId, fn($q) => $q->where('caisses.boutique_id', $boutiqueId))
            ->whereNull('date_fermeture')
            ->exists();

        // Sales chart data (last 7 days)
        $salesChartData = [];
        $salesChartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $salesChartLabels[] = $date->format('D');
            $total = DB::table('ventes')
                ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
                ->whereDate('date_vente', $date)
                ->sum('total_ttc');
            $salesChartData[] = (float) $total;
        }

        // Top products
        $topProducts = DB::table('vente_lignes')
            ->join('ventes', 'vente_lignes.vente_id', '=', 'ventes.id')
            ->join('produits', 'vente_lignes.produit_id', '=', 'produits.id')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->whereBetween('ventes.date_vente', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->select('produits.nom', DB::raw('SUM(vente_lignes.quantite) as total_qte'), DB::raw('SUM(vente_lignes.total_ligne) as total_ca'))
            ->groupBy('produits.id', 'produits.nom')
            ->orderByDesc('total_qte')
            ->limit(5)
            ->get();

        // Low stock products
        $lowStockProducts = DB::table('stocks')
            ->join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->when($boutiqueId, fn($q) => $q->where('stocks.boutique_id', $boutiqueId))
            ->whereRaw('stocks.quantite <= produits.seuil_alerte')
            ->select('produits.nom', 'stocks.quantite', 'produits.seuil_alerte', 'produits.unite')
            ->orderBy('stocks.quantite')
            ->limit(10)
            ->get();

        // Recent sales
        $recentSales = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->join('clients', 'ventes.client_id', '=', 'clients.id')
            ->select('ventes.*', 'clients.nom as client_nom')
            ->orderByDesc('ventes.created_at')
            ->limit(5)
            ->get();

        return view('dashboard.index', [
            'stats' => [
                'ventes_jour' => (float) $ventesJour,
                'ventes_mois' => (float) $ventesMois,
                'valeur_stock' => (float) $valeurStock,
                'alertes_stock' => $alertesStock,
                'factures_en_attente' => $facturesEnAttente,
                'caisse_ouvert' => $caisseOuverte,
            ],
            'salesChartLabels' => $salesChartLabels,
            'salesChartData' => $salesChartData,
            'topProducts' => $topProducts,
            'lowStockProducts' => $lowStockProducts,
            'recentSales' => $recentSales,
        ]);
    }

    /**
     * Get dashboard stats via API.
     */
    public function stats(Request $request)
    {
        $boutiqueId = session('boutique_id');

        $ventesJour = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->whereDate('date_vente', Carbon::today())
            ->sum('total_ttc');

        $ventesMois = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->whereBetween('date_vente', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('total_ttc');

        $valeurStock = DB::table('stocks')
            ->when($boutiqueId, fn($q) => $q->where('stocks.boutique_id', $boutiqueId))
            ->join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->sum(DB::raw('stocks.quantite * produits.prix_achat'));

        $alertesStock = DB::table('stocks')
            ->when($boutiqueId, fn($q) => $q->where('stocks.boutique_id', $boutiqueId))
            ->join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->whereRaw('stocks.quantite <= produits.seuil_alerte')
            ->count();

        $facturesEnAttente = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->whereIn('statut', ['brouillon', 'en_attente'])
            ->count();

        $caisseOuverte = DB::table('caisse_sessions')
            ->join('caisses', 'caisse_sessions.caisse_id', '=', 'caisses.id')
            ->when($boutiqueId, fn($q) => $q->where('caisses.boutique_id', $boutiqueId))
            ->whereNull('date_fermeture')
            ->exists();

        return response()->json([
            'ventes_jour' => (float) $ventesJour,
            'ventes_mois' => (float) $ventesMois,
            'valeur_stock' => (float) $valeurStock,
            'alertes_stock' => $alertesStock,
            'factures_en_attente' => $facturesEnAttente,
            'caisse_ouvert' => $caisseOuverte,
        ]);
    }

    /**
     * Get recent activity for dashboard widget.
     */
    public function activity(Request $request)
    {
        $boutiqueId = session('boutique_id');
        $limit = $request->get('limit', 10);

        $recentSales = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->join('clients', 'ventes.client_id', '=', 'clients.id')
            ->select('ventes.*', 'clients.nom as client_nom')
            ->orderByDesc('ventes.created_at')
            ->limit($limit)
            ->get();

        return response()->json([
            'recent_sales' => $recentSales,
        ]);
    }

    /**
     * Get widgets data for dashboard.
     */
    public function widgets(Request $request)
    {
        $boutiqueId = session('boutique_id');

        // Sales chart data (last 7 days)
        $salesChartData = [];
        $salesChartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $salesChartLabels[] = $date->format('D');
            $total = DB::table('ventes')
                ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
                ->whereDate('date_vente', $date)
                ->sum('total_ttc');
            $salesChartData[] = (float) $total;
        }

        // Top products
        $topProducts = DB::table('vente_lignes')
            ->join('ventes', 'vente_lignes.vente_id', '=', 'ventes.id')
            ->join('produits', 'vente_lignes.produit_id', '=', 'produits.id')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->whereBetween('ventes.date_vente', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->select('produits.nom', DB::raw('SUM(vente_lignes.quantite) as total_qte'), DB::raw('SUM(vente_lignes.total_ligne) as total_ca'))
            ->groupBy('produits.id', 'produits.nom')
            ->orderByDesc('total_qte')
            ->limit(5)
            ->get();

        // Low stock products
        $lowStockProducts = DB::table('stocks')
            ->join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->when($boutiqueId, fn($q) => $q->where('stocks.boutique_id', $boutiqueId))
            ->whereRaw('stocks.quantite <= produits.seuil_alerte')
            ->select('produits.nom', 'stocks.quantite', 'produits.seuil_alerte', 'produits.unite')
            ->orderBy('stocks.quantite')
            ->limit(10)
            ->get();

        // Recent sales
        $recentSales = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->join('clients', 'ventes.client_id', '=', 'clients.id')
            ->select('ventes.*', 'clients.nom as client_nom')
            ->orderByDesc('ventes.created_at')
            ->limit(5)
            ->get();

        return response()->json([
            'salesChartLabels' => $salesChartLabels,
            'salesChartData' => $salesChartData,
            'topProducts' => $topProducts,
            'lowStockProducts' => $lowStockProducts,
            'recentSales' => $recentSales,
        ]);
    }

    /**
     * Get notifications for topbar.
     */
    public function notifications(Request $request)
    {
        $boutiqueId = session('boutique_id');
        $limit = $request->get('limit', 10);

        // Build notifications from various sources
        $notifications = [];

        // Low stock alerts
        $lowStock = DB::table('stocks')
            ->join('produits', 'stocks.produit_id', '=', 'produits.id')
            ->when($boutiqueId, fn($q) => $q->where('stocks.boutique_id', $boutiqueId))
            ->whereRaw('stocks.quantite <= produits.seuil_alerte')
            ->select('produits.nom', 'stocks.quantite', 'produits.seuil_alerte', 'produits.unite')
            ->orderBy('stocks.quantite')
            ->limit(5)
            ->get();

        foreach ($lowStock as $item) {
            $notifications[] = [
                'id' => 'stock_' . $item->nom,
                'type' => 'stock_alert',
                'title' => 'Stock faible : ' . $item->nom,
                'message' => "Quantité actuelle : {$item->quantite} {$item->unite} (seuil : {$item->seuil_alerte} {$item->unite})",
                'created_at' => now()->toISOString(),
                'read_at' => null,
                'url' => route('stock.alertes'),
            ];
        }

        // Pending invoices
        $pendingInvoices = DB::table('ventes')
            ->when($boutiqueId, fn($q) => $q->where('ventes.boutique_id', $boutiqueId))
            ->whereIn('statut', ['brouillon', 'en_attente'])
            ->select('id', 'numero', 'total_ttc', 'created_at')
            ->orderByDesc('created_at')
            ->limit(3)
            ->get();

        foreach ($pendingInvoices as $invoice) {
            $notifications[] = [
                'id' => 'invoice_' . $invoice->id,
                'type' => 'pending_invoice',
                'title' => 'Facture en attente : ' . $invoice->numero,
                'message' => 'Montant : ' . number_format($invoice->total_ttc, 0, ',', ' ') . ' FCFA',
                'created_at' => $invoice->created_at,
                'read_at' => null,
                'url' => route('ventes.show', $invoice->id),
            ];
        }

        // Sort by date desc
        usort($notifications, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));

        $unreadCount = count(array_filter($notifications, fn($n) => !$n['read_at']));

        return response()->json([
            'notifications' => array_slice($notifications, 0, $limit),
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark notification as read.
     */
    public function markNotificationRead(Request $request, $id)
    {
        // For now, just return success (notifications are computed dynamically)
        return response()->json(['success' => true]);
    }
}