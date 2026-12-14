<?php

namespace Tests\Feature;

use App\Models\Boutique;
use App\Models\Caisse;
use App\Models\CaisseSession;
use App\Models\MouvementCaisse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MouvementCaisseTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Boutique $boutique;

    protected function setUp(): void
    {
        parent::setUp();

        $this->boutique = Boutique::factory()->create();
        $this->user = User::factory()->create(['boutique_id' => $this->boutique->id]);
        $this->actingAs($this->user)->withSession(['boutique_id' => $this->boutique->id]);
    }

    private function caisse(?int $boutiqueId = null, ?string $statut = 'ouverte'): Caisse
    {
        $caisse = Caisse::forceCreate([
            'boutique_id' => $boutiqueId ?? $this->boutique->id,
            'nom' => 'Caisse test',
        ]);

        if ($statut) {
            CaisseSession::forceCreate([
                'caisse_id' => $caisse->id,
                'user_id' => $this->user->id,
                'montant_ouverture' => 0,
                'date_ouverture' => now(),
                'statut' => $statut,
            ]);
        }

        return $caisse;
    }

    private function donnees(Caisse $caisse, array $extra = []): array
    {
        return array_merge([
            'caisse_id' => $caisse->id,
            'type' => 'depot',
            'montant' => 5000,
            'libelle' => 'Fond de caisse',
            'date_mouvement' => now()->format('Y-m-d\TH:i'),
        ], $extra);
    }

    public function test_un_mouvement_est_enregistre_sans_creer_de_session_ni_de_vente(): void
    {
        $caisse = $this->caisse();

        $this->post(route('caisse.mouvements.store'), $this->donnees($caisse))
            ->assertRedirect(route('caisse.mouvements.index'));

        $this->assertDatabaseHas('mouvements_caisse', ['type' => 'depot', 'montant' => 5000]);
        $this->assertSame(1, CaisseSession::count());
        $this->assertSame(0, DB::table('ventes')->count());
    }

    public function test_refus_sans_session_ouverte(): void
    {
        $caisse = $this->caisse(statut: null);

        $this->post(route('caisse.mouvements.store'), $this->donnees($caisse))
            ->assertSessionHasErrors('caisse_id');

        $this->assertSame(0, MouvementCaisse::count());
    }

    public function test_refus_pour_la_caisse_d_une_autre_boutique(): void
    {
        $autre = Boutique::factory()->create();
        $caisse = $this->caisse($autre->id);

        $this->post(route('caisse.mouvements.store'), $this->donnees($caisse))
            ->assertSessionHasErrors('caisse_id');

        $this->assertSame(0, MouvementCaisse::count());
    }

    public function test_modification_suppression_et_pages(): void
    {
        $caisse = $this->caisse();
        $this->post(route('caisse.mouvements.store'), $this->donnees($caisse));
        $mouvement = MouvementCaisse::firstOrFail();

        $this->get(route('caisse.mouvements.index'))->assertOk();
        $this->get(route('caisse.mouvements.create'))->assertOk();
        $this->get(route('caisse.mouvements.show', $mouvement))->assertOk();
        $this->get(route('caisse.mouvements.edit', $mouvement))->assertOk();

        $this->put(route('caisse.mouvements.update', $mouvement), $this->donnees($caisse, ['montant' => 7000]));
        $this->assertDatabaseHas('mouvements_caisse', ['id' => $mouvement->id, 'montant' => 7000]);

        $this->delete(route('caisse.mouvements.destroy', $mouvement));
        $this->assertDatabaseMissing('mouvements_caisse', ['id' => $mouvement->id]);
    }

    public function test_un_mouvement_d_une_session_fermee_est_protege(): void
    {
        $caisse = $this->caisse();
        $this->post(route('caisse.mouvements.store'), $this->donnees($caisse));
        $mouvement = MouvementCaisse::firstOrFail();
        CaisseSession::query()->update(['statut' => 'fermee']);

        $this->delete(route('caisse.mouvements.destroy', $mouvement))->assertSessionHas('error');

        $this->assertDatabaseHas('mouvements_caisse', ['id' => $mouvement->id]);
    }
}
