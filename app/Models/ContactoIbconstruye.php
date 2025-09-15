<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactoIbconstruye extends Model
{
    use HasFactory;

    protected $table = 'contactos_ibconstruye';

    protected $fillable = [
        'nombre',
        'telefono',
        'tipo_cliente', // 'natural' o 'empresa'
        'empresa',      // solo para empresas
        'origen',       // 'chatbot_constructor', 'botman_constructor', 'formulario_web'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Scope para filtrar por tipo de cliente
    public function scopePersonasNaturales($query)
    {
        return $query->where('tipo_cliente', 'natural');
    }

    public function scopeEmpresas($query)
    {
        return $query->where('tipo_cliente', 'empresa');
    }

    public function scopeOrigenChatbot($query)
    {
        return $query->whereIn('origen', ['chatbot_constructor', 'botman_constructor']);
    }

    // Accessor para mostrar el tipo de cliente formateado
    public function getTipoClienteFormattedAttribute()
    {
        return $this->tipo_cliente === 'natural' ? 'Persona Natural' : 'Empresa';
    }

    // Accessor para mostrar el nombre completo (incluye empresa si aplica)
    public function getNombreCompletoAttribute()
    {
        if ($this->tipo_cliente === 'empresa' && $this->empresa) {
            return "{$this->nombre} ({$this->empresa})";
        }
        return $this->nombre;
    }
}