<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Extension Twig pour formater les numéros de téléphone.
 */
class PhoneFormatedExtension extends AbstractExtension
{
    /**
     * Déclare un filtre Twig personnalisé appelé "format_phone".
     * 
     * Pour l'utiliser dans Twig : 
     *   {{ result.phone|format_phone }}
     * 
     * Assurez-vous d'enregistrer cette extension dans `config/services.yaml` :
     * 
     * services:
     *     App\Twig\PhoneFormatedExtension:
     *         tags: ['twig.extension']
     * 
     * @return array
     */
    public function getFilters(): array
    {
        return [
            new TwigFilter('format_phone', [$this, 'formatPhone']),
        ];
    }

    /**
     * Formate un numéro de téléphone en ajoutant un espace tous les deux chiffres.
     * 
     * @param string $phone Le numéro de téléphone à formater.
     * @return string Le numéro formaté (ex: "06 12 34 56 78").
     */
    public function formatPhone(string $phone): string
    {
        // Supprime tout ce qui n'est pas un chiffre (ex: espaces, tirets, points, etc.)
        $phone = preg_replace('/\D/', '', $phone);

        // Ajoute un espace tous les 2 chiffres et supprime l'espace final
        return trim(preg_replace('/(\d{2})/', '$1 ', $phone));
    }
}
