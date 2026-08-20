<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class funcionarios extends Model
{
 
    protected $fillable = ['nome', 'matricula', 'cargo', 'setor_id'];
 
    public $timestamps = false;
 
    public function setor()
    {
        return $this->belongsTo(Setor::class, 'setor_id');
    }
}