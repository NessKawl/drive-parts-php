<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovMovimentacao extends Model
{
    //

    use HasFactory;

    protected $table = 'est_estoque';
    protected $primarykey = 'mov_id';

    public $timestamps = false;

    protected $fillable = [

        'mov_data',
        'mov_qtd',
        'mov_tipo',
        'pro_id',
        'ven_id'

    ];

    public function produto()
    {
        return $this->belongsTo(ProProduto::class, 'pro_id', 'pro_id');
    }

    public function venda()
    {
        return $this->belongsTo(VenVenda::class, 'ven_id', 'ven_id');
    }
}
