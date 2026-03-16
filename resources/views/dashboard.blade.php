<x-app-layout>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div id="login-message" class="p-6 text-gray-900">
            {{ __("You're logged in as") }} {{ Auth::user()->name }}
        </div>

    </div>
</div>

<script>
    setTimeout(() => {
        const el = document.getElementById('login-message');
        if (el) {
            el.style.transition = 'opacity 0.5s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }
    }, 5000);
</script>


</x-app-layout>
