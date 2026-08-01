<div class="bg-dark text-white d-flex flex-column"
     style="
        width:280px;
        height:100vh;
        position:fixed;
        top:0;
        left:0;
        overflow-y:auto;
        z-index:1000;
     ">

    <div class="p-4">

        <h2 class="fw-bold mb-5">
            EduTask
        </h2>

        <a href="{{ route('siswa.dashboard') }}"
           class="btn {{ request()->routeIs('siswa.dashboard') ? 'btn-primary' : 'btn-dark' }} text-start w-100 mb-2">

            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard

        </a>

        <div class="text-secondary text-uppercase mt-4 mb-2">
            Menu Siswa
        </div>

        <a href="{{ route('siswa.tugas.index') }}"
           class="btn {{ request()->routeIs('siswa.tugas.*') ? 'btn-primary' : 'btn-dark' }} text-start w-100 mb-2">

            <i class="bi bi-journal-bookmark me-2"></i>
            Tugas Saya

        </a>

        <a href="{{ route('siswa.pengumpulan.index') }}"
           class="btn {{ request()->routeIs('siswa.pengumpulan.*') ? 'btn-primary' : 'btn-dark' }} text-start w-100 mb-2">

            <i class="bi bi-upload me-2"></i>
            Pengumpulan Saya

        </a>

        <a href="{{ route('siswa.nilai.index') }}"
           class="btn {{ request()->routeIs('siswa.nilai.*') ? 'btn-primary' : 'btn-dark' }} text-start w-100 mb-2">

            <i class="bi bi-award me-2"></i>
            Nilai Saya

        </a>

        <a href="{{ route('siswa.profil') }}"
           class="btn {{ request()->routeIs('siswa.profil') ? 'btn-primary' : 'btn-dark' }} text-start w-100">

            <i class="bi bi-person-circle me-2"></i>
            Profil

        </a>

    </div>

    <div class="mt-auto p-4">

        <div class="border-top border-secondary pt-3 mb-3">

            <div class="fw-bold">
                {{ auth()->user()->name }}
            </div>

            <small class="text-secondary">
                Siswa
            </small>

        </div>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button class="btn btn-danger w-100">

                <i class="bi bi-box-arrow-right me-2"></i>

                Logout

            </button>

        </form>

    </div>

</div>