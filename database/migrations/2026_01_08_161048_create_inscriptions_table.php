<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
/**
* Run the migrations.
*/
public function up(): void
{
Schema::create('inscriptions', function (Blueprint $table) {
$table->id();
$table->date('dateInscription');
$table->string('statutInscription');
$table->unsignedBigInteger('participant_id');
$table->unsignedBigInteger('evenement_id');
$table->timestamps();
$table->foreign('participant_id')->references('id')->on('participants')->onDelete('cascade');
$table->foreign('evenement_id')->references('id')->on('evenements')->onDelete('cascade');
});

}
/**
* Reverse the migrations.
*/
public function down(): void
{
Schema::dropIfExists('inscriptions');
}
};