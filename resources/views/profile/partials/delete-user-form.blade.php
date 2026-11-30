@php
    $deleteOpen = $errors->userDeletion->any();
@endphp

<div class="card-box">
    <div class="card-box-body">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
            <div style="max-width: 620px;">
                <p style="font-size: 13px; font-weight: 600; color: var(--mut); margin: 0 0 4px; text-transform: uppercase; letter-spacing: .04em;">
                    Suppression du compte
                </p>
                <p style="font-size: 13px; color: var(--mut); margin: 0; line-height: 1.5;">
                    La suppression retire définitivement votre accès et vos données. Cette action est irréversible.
                </p>
            </div>

            <button type="button" class="prof-danger"
                    data-prof-toggle="panneau-suppression"
                    data-label-closed="Supprimer mon compte"
                    data-label-open="Annuler"
                    aria-controls="panneau-suppression"
                    aria-expanded="{{ $deleteOpen ? 'true' : 'false' }}">Supprimer mon compte</button>
        </div>

        <div class="prof-panel" id="panneau-suppression" @if(! $deleteOpen) hidden @endif>

            <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Supprimer définitivement votre compte ? Cette action est irréversible.')">
                @csrf
                @method('delete')

                <p style="font-size: 13.5px; color: var(--fg); margin: 0 0 14px; line-height: 1.5;">
                    Confirmez avec votre mot de passe pour supprimer définitivement votre compte.
                </p>

                <div class="form-group" style="max-width: 340px;">
                    <label class="form-label" for="delete_password">Mot de passe</label>
                    <input id="delete_password" name="password" type="password" class="form-control-custom"
                           autocomplete="current-password"
                           aria-invalid="{{ $errors->userDeletion->has('password') ? 'true' : 'false' }}">
                    @if($errors->userDeletion->has('password'))
                        <p class="prof-error">{{ $errors->userDeletion->first('password') }}</p>
                    @endif
                </div>

                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <button type="submit" class="prof-btn-danger">
                        <svg class="i" aria-hidden="true"><use href="#trash"/></svg>
                        <span>Supprimer définitivement</span>
                    </button>
                    <button type="button" class="btn-sec" data-prof-close="panneau-suppression">Annuler</button>
                </div>
            </form>
        </div>
    </div>
</div>
