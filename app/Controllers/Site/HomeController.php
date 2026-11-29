<?php
/**
 * Page d'accueil : présentation, fenêtre de code « profil.lua »,
 * projets mis en avant (filtrables) et aperçu du parcours.
 */

declare(strict_types=1);

namespace App\Controllers\Site;

use App\Core\Request;
use App\Models\Project;
use App\Models\SkillTheme;
use App\Models\TimelineEntry;

final class HomeController extends SiteController
{
    /** Nombre de projets mis en avant affichés. */
    private const FEATURED = 4;

    /** Nombre d'entrées du parcours affichées en aperçu. */
    private const TIMELINE = 3;

    public function index(): void
    {
        $featured = Project::featured(self::FEATURED);

        // Puces de filtre : catégories des projets affichés, sans doublon.
        $categories = [];
        foreach ($featured as $project) {
            foreach ($project['categories'] as $cat) {
                $slug = (string) $cat['slug'];
                if (!isset($categories[$slug])) {
                    $categories[$slug] = ['name' => (string) $cat['name'], 'slug' => $slug, 'project_count' => 0];
                }
                $categories[$slug]['project_count']++;
            }
        }
        $categories = array_values($categories);

        // ?categorie= (sans JavaScript) : seul un slug présent dans la liste est retenu.
        $requested = Request::query('categorie');
        $active = in_array($requested, array_column($categories, 'slug'), true) ? $requested : null;

        // Thème « pro » : chiffres clés, domaines de compétences et bloc « En bref ».
        // Thème « v3 » : en plus, carte des projets (tous les projets publiés et
        // tout le parcours) et nombre de labs (projets techniques « TP & CTF »).
        $extra = [];
        if (theme() !== 'classic') {
            $games = Project::published('game');
            $tech  = Project::published('tech');
            $extra = [
                'themes'       => SkillTheme::tree(),
                'projectCount' => count($games) + count($tech),
                'facts'        => $this->facts(),
                'internship'   => $this->internshipWanted() ? $this->internshipSentence() : '',
                'gameProjects' => $games,
                'techProjects' => $tech,
                'labCount'     => count(array_filter($tech, static fn (array $p): bool =>
                    in_array('tp-ctf', array_column($p['categories'], 'slug'), true))),
                'timelineAll'  => TimelineEntry::published(),
                'cvAvailable'  => $this->cvAvailable(),
            ];
        }

        $this->render('site/home', $extra + [
            'featured'     => $featured,
            'categories'   => count($categories) > 1 ? $categories : [],
            'active'       => count($categories) > 1 ? $active : null,
            'timeline'     => array_slice(TimelineEntry::published(), 0, self::TIMELINE),
            'cvAvailable'  => $this->cvAvailable(),
            'meta'         => [
                'description' => setting('meta_description'),
                'canonical'   => '/',
            ],
        ]);
    }
}
