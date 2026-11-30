@extends('layout')

@section('title', 'Mon compte - ENEAM')
@section('heading', 'Mon compte')
@section('subheading', 'Vos informations personnelles, votre mot de passe et la gestion du compte')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- ===== CARTE D'IDENTITÉ ===== --}}
    <div class="card-box">
        <div class="card-box-body" style="display: flex; align-items: center; gap: 18px; flex-wrap: wrap;">
            <div style="width: 56px; height: 56px; border-radius: 14px; background: var(--soft); color: var(--pri); display: grid; place-items: center; font: 700 22px 'EB Garamond', serif; flex: none;">
                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>

            <div style="min-width: 0;">
                <p style="font: 700 20px 'EB Garamond', serif; color: var(--pri); margin: 0;">{{ $user->name }}</p>
                <p style="font-size: 13px; color: var(--mut); margin: 2px 0 8px;">{{ $user->email }}</p>

                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <span class="badge-pill" style="background: var(--soft); color: var(--pri); border-color: var(--bd);">
                        {{ $user->role?->nom ?? 'Rôle non défini' }}
                    </span>
                    @if($user->departement)
                        <span class="badge-pill" style="background: #ecfdf5; color: #047857; border-color: #a7f3d0;">
                            {{ $user->departement->nom }}
                        </span>
                    @endif
                    <span class="badge-status {{ $user->actif ? 'badge-active' : 'badge-inactive' }}">
                        {{ $user->actif ? 'Compte actif' : 'Compte désactivé' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    @include('profile.partials.update-profile-information-form')
    @include('profile.partials.update-password-form')
    @include('profile.partials.delete-user-form')

</div>
@endsection

@push('styles')
<style>
.prof-panel[hidden]{display:none}
.prof-panel{margin-top:20px;padding-top:20px;border-top:1px solid var(--bd)}
.prof-toggle{background:none;border:1px solid var(--bd);border-radius:10px;padding:8px 14px;font:500 13px Inter,sans-serif;color:var(--mut);cursor:pointer;transition:all .2s}
.prof-toggle:hover{background:var(--soft);color:var(--pri);border-color:var(--pri2)}
.prof-toggle[aria-expanded="true"]{background:var(--pri);color:#fff;border-color:var(--pri)}
.prof-danger{background:none;border:0;padding:0;font:600 13px Inter,sans-serif;color:#94a3b8;text-decoration:underline;cursor:pointer}
.prof-danger:hover{color:#dc2626}
.prof-btn-danger{display:inline-flex;align-items:center;gap:8px;background:#dc2626;color:#fff;border:0;border-radius:10px;padding:10px 18px;font:500 14px Inter,sans-serif;cursor:pointer;transition:background .2s}
.prof-btn-danger:hover{background:#b91c1c}
.prof-error{margin-top:6px;font-size:13px;color:#ef4444}
.prof-hint{margin-top:6px;font-size:12.5px;color:var(--mut)}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function setPanel(id, open) {
        var panel = document.getElementById(id);
        if (!panel) return;

        panel.hidden = !open;

        document.querySelectorAll('[data-prof-toggle="' + id + '"]').forEach(function (button) {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (button.dataset.labelOpen) {
                button.textContent = open ? button.dataset.labelOpen : button.dataset.labelClosed;
            }
        });

        if (open) {
            var first = panel.querySelector('input, select');
            if (first) first.focus();
        }
    }

    document.querySelectorAll('[data-prof-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            var panel = document.getElementById(this.dataset.profToggle);
            if (panel) setPanel(this.dataset.profToggle, panel.hidden);
        });
    });

    document.querySelectorAll('[data-prof-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            setPanel(this.dataset.profClose, false);
        });
    });
});
</script>
@endpush
