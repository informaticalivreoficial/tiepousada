@component('mail::message')
# Olá, {{ $nome }}

Use o código abaixo para concluir seu acesso ao painel **{{ $site }}**.

@component('mail::panel')
<div style="text-align: center; font-size: 30px; letter-spacing: 10px; font-weight: bold;">
    {{ $codigo }}
</div>
@endcomponent

Este código expira em **{{ $validade }} minutos** e só pode ser usado uma vez.

Se você não tentou entrar, ignore este e-mail e considere trocar sua senha.

Obrigado,<br>
{{ $site }}
@endcomponent
