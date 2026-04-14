@extends('layouts.app')
@section('title', 'Modifier ' . $student->last_name)
@section('page-title', 'Modifier un élève')

@section('content')
<div style="max-width:580px;">

    {{-- Breadcrumb --}}
    <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:1.5rem;font-size:.8rem;">
        <a href="{{ route('students.index') }}" style="color:#10b981;text-decoration:none;font-weight:500;display:flex;align-items:center;gap:.35rem;"
           onmouseover="this.style.color='#059669'" onmouseout="this.style.color='#10b981'">
            <svg style="width:.9rem;height:.9rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M15 6a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Élèves
        </a>
        <svg style="width:.8rem;height:.8rem;color:#cbd5e1;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span style="color:#1e293b;font-weight:600;">{{ $student->last_name }} {{ $student->first_name }}</span>
        <svg style="width:.8rem;height:.8rem;color:#cbd5e1;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
        </svg>
        <span style="color:#64748b;">Modifier</span>
    </div>

    {{-- Card --}}
    <div style="background:#fff;border-radius:1.25rem;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.06);overflow:hidden;">
        {{-- Card header --}}
        <div style="padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:1rem;">
            @php
                $colors = ['#6366f1','#0ea5e9','#10b981','#f59e0b','#ec4899','#8b5cf6'];
                $avatarColor = $colors[crc32($student->last_name) % count($colors)];
            @endphp
            <div style="width:3rem;height:3rem;border-radius:50%;background:{{ $avatarColor }};display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1rem;font-weight:800;color:#fff;box-shadow:0 4px 12px rgba(0,0,0,.15);">
                {{ strtoupper(substr($student->first_name,0,1).substr($student->last_name,0,1)) }}
            </div>
            <div style="flex:1;">
                <h2 style="font-size:1rem;font-weight:700;color:#1e293b;margin:0;">{{ $student->last_name }} {{ $student->first_name }}</h2>
                <p style="font-size:.8rem;color:#94a3b8;margin:.15rem 0 0;">Modifier les informations de cet élève</p>
            </div>
            @if($student->student_code)
                <span style="font-family:monospace;font-size:.75rem;color:#64748b;background:#f1f5f9;padding:.25rem .625rem;border-radius:.5rem;border:1px solid #e2e8f0;">{{ $student->student_code }}</span>
            @endif
        </div>

        {{-- Error alert --}}
        @if($errors->any())
        <div style="margin:1.25rem 1.5rem 0;padding:1rem 1.25rem;background:linear-gradient(135deg,#fef2f2,#fff);border:1px solid #fecaca;border-radius:1rem;display:flex;align-items:flex-start;gap:.875rem;">
            <div style="width:2rem;height:2rem;border-radius:.625rem;background:linear-gradient(135deg,#ef4444,#f87171);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:1rem;height:1rem;color:#fff;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>
            <div>
                <p style="font-size:.8125rem;font-weight:600;color:#dc2626;margin:0 0 .35rem;">Veuillez corriger les erreurs suivantes&nbsp;:</p>
                <ul style="margin:0;padding-left:1.1rem;font-size:.8rem;color:#ef4444;">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data" style="padding:1.5rem;display:flex;flex-direction:column;gap:1.25rem;">
            @csrf @method('PUT')
        {{-- Photo d\'identité --}}
        <div style="margin-bottom:.5rem;">
            <label style="font-size:.8rem;font-weight:700;color:#374151;display:block;margin-bottom:.5rem;">Photo d\'identité</label>
            <div style="display:flex;align-items:flex-start;gap:1rem;">
                <div id="photoPreviewWrap"
                     style="width:7rem;height:8.5rem;border-radius:.875rem;border:2px dashed #e2e8f0;background:#f8fafc;overflow:hidden;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;"
                     onclick="document.getElementById('photoInput').click()"
                     onmouseover="this.style.borderColor='#10b981'" onmouseout="this.style.borderColor='#e2e8f0'">
                    @if($student->photo_url)
                        <img id="photoPreview" src="{{ $student->photo_url }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                        <div id="photoPlaceholder" style="display:none;"></div>
                    @else
                        <img id="photoPreview" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;">
                        <div id="photoPlaceholder" style="text-align:center;padding:.5rem;">
                            <svg style="width:2rem;height:2rem;color:#cbd5e1;" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <p style="font-size:.65rem;color:#94a3b8;margin:.25rem 0 0;">Aucune photo</p>
                        </div>
                    @endif
                </div>
                <div style="font-size:.75rem;color:#94a3b8;padding-top:.5rem;line-height:1.6;">
                    JPG, PNG ou WEBP<br>Maximum 2 Mo<br><br>
                    <input type="file" id="photoInput" name="photo" accept="image/jpeg,image/jpg,image/png,image/webp" style="display:none;" onchange="previewPhoto(this)">
                    <button type="button" onclick="document.getElementById('photoInput').click()"
                        style="padding:.3rem .75rem;background:#f1f5f9;border:1px solid #e2e8f0;border-radius:.5rem;font-size:.75rem;font-weight:600;color:#64748b;cursor:pointer;">
                        Changer la photo
                    </button>
                    @if($student->photo_url)
                    <br><label style="display:flex;align-items:center;gap:.3rem;margin-top:.5rem;cursor:pointer;color:#ef4444;font-weight:600;">
                        <input type="checkbox" name="remove_photo" value="1" style="accent-color:#ef4444;">
                        Supprimer la photo
                    </label>
                    @endif
                </div>
            </div>
        </div>


            {{-- Identité --}}
            <div style="padding:.875rem 1rem 1rem;background:#f8fafc;border-radius:.875rem;border:1.5px solid #e2e8f0;">
                <p style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin:0 0 1rem;display:flex;align-items:center;gap:.5rem;">
                    <svg style="width:.8rem;height:.8rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Identité
                </p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    <div>
                        <label for="last_name" style="font-size:.8125rem;font-weight:600;color:#374151;display:block;margin-bottom:.5rem;">
                            Nom <span style="color:#ef4444;">*</span>
                        </label>
                        <input id="last_name" name="last_name" type="text"
                            value="{{ old('last_name', $student->last_name) }}" required
                            style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;font-weight:600;color:#1e293b;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;"
                            onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.1)'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        @error('last_name')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="first_name" style="font-size:.8125rem;font-weight:600;color:#374151;display:block;margin-bottom:.5rem;">
                            Prénom <span style="color:#ef4444;">*</span>
                        </label>
                        <input id="first_name" name="first_name" type="text"
                            value="{{ old('first_name', $student->first_name) }}" required
                            style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;font-weight:600;color:#1e293b;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;"
                            onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.1)'"
                            onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        @error('first_name')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            
            {{-- Lieu de naissance --}}
            <div>
                <label style="display:flex;align-items:center;gap:.375rem;font-size:.8rem;font-weight:700;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.8rem;height:.8rem;color:#94a3b8;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Lieu de naissance
                </label>
                <input type="text" name="place_of_birth" value="{{ old('place_of_birth', $student->place_of_birth) }}" placeholder="Yaoundé, Douala…"
                    style="width:100%;padding:.65rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;color:#374151;outline:none;box-sizing:border-box;"
                    onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.1)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
            </div>
{{-- Code élève --}}
            <div>
                <label for="student_code" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.875rem;height:.875rem;color:#10b981;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                    </svg>
                    Code élève
                </label>
                <input id="student_code" name="student_code" type="text"
                    value="{{ old('student_code', $student->student_code) }}"
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;font-family:monospace;color:#475569;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;"
                    onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.1)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                @error('student_code')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
            </div>

            {{-- Salle de classe --}}
            <div>
                <label for="classroom_id" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                    <svg style="width:.875rem;height:.875rem;color:#10b981;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Salle de classe
                </label>
                <select id="classroom_id" name="classroom_id"
                    style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;color:#374151;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;cursor:pointer;"
                    onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.1)'"
                    onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                    <option value="">— Aucune salle —</option>
                    @foreach($classrooms as $c)
                        <option value="{{ $c->id }}" {{ old('classroom_id', $student->classroom_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('classroom_id')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
            </div>

            {{-- Date + Genre --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                <div>
                    <label for="date_of_birth" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                        <svg style="width:.875rem;height:.875rem;color:#10b981;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Date de naissance
                    </label>
                    <input id="date_of_birth" name="date_of_birth" type="date"
                        value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                        style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;color:#374151;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;"
                        onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.1)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                    @error('date_of_birth')<p style="margin:.3rem 0 0;font-size:.75rem;color:#ef4444;font-weight:500;">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="gender" style="display:flex;align-items:center;gap:.375rem;font-size:.8125rem;font-weight:600;color:#374151;margin-bottom:.5rem;">
                        <svg style="width:.875rem;height:.875rem;color:#10b981;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Genre
                    </label>
                    <select id="gender" name="gender"
                        style="width:100%;padding:.625rem .875rem;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.875rem;color:#374151;background:#fff;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;cursor:pointer;"
                        onfocus="this.style.borderColor='#10b981';this.style.boxShadow='0 0 0 3px rgba(16,185,129,.1)'"
                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'">
                        <option value="">—</option>
                        <option value="male"   {{ old('gender', $student->gender) === 'male'   ? 'selected' : '' }}>Garçon</option>
                        <option value="female" {{ old('gender', $student->gender) === 'female' ? 'selected' : '' }}>Fille</option>
                        <option value="other"  {{ old('gender', $student->gender) === 'other'  ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>
            </div>

            {{-- Actions --}}
            <div style="display:flex;justify-content:flex-end;gap:.625rem;padding-top:.75rem;border-top:1px solid #f1f5f9;">
                <a href="{{ route('students.index') }}"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1rem;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#64748b;text-decoration:none;transition:all .15s;"
                    onmouseover="this.style.background='#f1f5f9';this.style.borderColor='#cbd5e1'"
                    onmouseout="this.style.background='#f8fafc';this.style.borderColor='#e2e8f0'">
                    <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Annuler
                </a>
                <button type="submit"
                    style="display:inline-flex;align-items:center;gap:.375rem;padding:.5rem 1.25rem;background:linear-gradient(135deg,#10b981,#34d399);border:none;border-radius:.75rem;font-size:.8125rem;font-weight:600;color:#fff;cursor:pointer;transition:all .15s;box-shadow:0 2px 8px rgba(16,185,129,.35);"
                    onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 14px rgba(16,185,129,.45)'"
                    onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(16,185,129,.35)'">
                    <svg style="width:.875rem;height:.875rem;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    Enregistrer les modifications
                </button>
            </div>
        </form>
    </div>
</div>
<script>
function previewPhoto(input) {
    const preview = document.getElementById('photoPreview');
    const placeholder = document.getElementById('photoPlaceholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            preview.style.display = 'block';
            if (placeholder) placeholder.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
