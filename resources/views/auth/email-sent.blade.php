@extends('layouts.pageprin1')

@section('email-sent')
<div class="container" style="text-align: center; margin-top: 80px; padding: 40px 20px;">
    <div style="background: white; border-radius: 12px; padding: 40px 30px; 
                box-shadow: 0 4px 20px rgba(0, 100, 102, 0.15); 
                max-width: 500px; margin: 0 auto; border: 1px solid #e0f7fa;">
        
        <!-- 🔹 Logo DRÄXLMAIER -->
        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQaXfNL95ipPqJh9m9ijdt4n_PkIXjhdjYENg&s" 
             alt="DRÄXLMAIER Logo" 
             style="width: 190px; margin-left: 120px;">

        <!-- 🔹 Icône succès -->
        <div style="font-size: 48px; margin-bottom: 20px;">✅</div>
        
        <h2 style="color: #006466; font-size: 28px; font-weight: 600; margin-bottom: 20px;">
            Email envoyé avec succès
        </h2>

        <p style="color: #555; font-size: 16px; line-height: 1.6; margin-bottom: 15px;">
            Un lien de réinitialisation de mot de passe a été envoyé à votre adresse e-mail 
            <strong>{{ $email }}</strong>.
        </p>

        <p style="color: #666; font-size: 14px; line-height: 1.5; margin-bottom: 25px;">
            Veuillez vérifier votre boîte de réception (et votre dossier spam).
        </p>
    </div>
</div>

<style>
    .btn-primary:hover {
        background: linear-gradient(135deg, #008688, #006466) !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 100, 102, 0.4) !important;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .container > div {
        animation: fadeIn 0.6s ease-out;
    }
</style>
@endsection
