<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('airsoft:info',function(){ $this->info('Airsoft AFFE - aplicação independente.'); })->purpose('Informações básicas do sistema Airsoft AFFE');