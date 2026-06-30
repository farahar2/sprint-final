<?php

namespace App\Jobs;

use App\Models\RawContent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class TraiterRawContentJob implements ShouldQueue
{
    use Queueable;

    // Le RawContent est injecté dans le constructeur
    public function __construct(public RawContent $rawContent) {}

    public function handle(): void
    {
        // Simule un traitement lent (l'IA viendra au LAB 4)
        sleep(5);

        // Met à jour le statut en base
        $this->rawContent->update(['statut' => 'traite']);
    }
}