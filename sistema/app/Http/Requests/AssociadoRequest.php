<?php

namespace App\Http\Requests;

use App\Models\Associado;
use App\Models\CategoriaAssociado;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssociadoRequest extends FormRequest
{
    // O acesso já é controlado pelo middleware de perfil nas rotas.
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Na edição, ignora o próprio associado na checagem de matrícula repetida.
        $id = $this->route('associado')?->id;

        return [
            'matricula' => ['required', 'string', 'max:20', Rule::unique(Associado::class, 'matricula')->ignore($id)],
            'nome' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'data_ingresso' => ['required', 'date'],
            'categoria_id' => ['required', Rule::exists(CategoriaAssociado::class, 'id')],
            'situacao' => ['required', Rule::in(['ativo', 'inativo', 'desligado'])],
            'data_desligamento' => ['nullable', 'date', 'after_or_equal:data_ingresso'],
            'observacoes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'matricula' => 'matrícula',
            'nome' => 'nome',
            'email' => 'e-mail',
            'telefone' => 'telefone',
            'endereco' => 'endereço',
            'data_ingresso' => 'data de ingresso',
            'categoria_id' => 'categoria',
            'situacao' => 'situação',
            'data_desligamento' => 'data de desligamento',
            'observacoes' => 'observações',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'unique' => 'Já existe um associado com esta :attribute.',
            'max' => 'O campo :attribute deve ter no máximo :max caracteres.',
            'email' => 'Informe um e-mail válido.',
            'date' => 'Informe uma data válida em :attribute.',
            'after_or_equal' => 'A :attribute não pode ser anterior à data de ingresso.',
            'in' => 'Valor inválido para :attribute.',
            'exists' => 'Categoria inválida.',
        ];
    }
}