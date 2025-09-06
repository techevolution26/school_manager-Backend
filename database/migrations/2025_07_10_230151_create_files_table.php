<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
    {
        Schema::create('files', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('tenant_id')->index();
            $t->unsignedBigInteger('uploaded_by')->index(); // users.id
            $t->string('disk');          // local, s3
            $t->string('path');
            $t->string('mime_type');
            $t->unsignedBigInteger('size');
            $t->timestamps();

            $t->foreign('tenant_id')->references('id')->on('tenants');
            $t->foreign('uploaded_by')->references('id')->on('users');
        });
    }

    public function down()
    {
        Schema::dropIfExists('files');
    }
};
