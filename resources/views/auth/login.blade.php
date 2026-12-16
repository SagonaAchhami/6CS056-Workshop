
<x-layouts.app title="Login">

    <div class="max-w-md mx-auto">

        <div class="bg-white border border-[#AA87AF] rounded-lg shadow-sm p-6">

            <h1 class="text-2xl font-bold text-[#66547C] mb-6 text-center">
                User Login
            </h1>

            @if(session('success'))
                <div class="bg-[#FBEBDA] text-[#66547C] border border-[#AA87AF] px-4 py-3 rounded-md mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 text-red-600 border border-red-200 px-4 py-3 rounded-md mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <x-form-input
                    name="email"
                    label="Email"
                    type="email"
                />

                <x-form-input
                    name="password"
                    label="Password"
                    type="password"
                />

                <button type="submit"
                    class="w-full bg-[#66547C] text-[#FBEBDA] px-5 py-2 rounded-md hover:bg-[#92745B] cursor-pointer mt-2">
                    Login
                </button>

            </form>

            <p class="text-center text-[#66547C] mt-5">
                Don't have an account?

                <a href="{{ route('register') }}"
                   class="text-[#92745B] font-medium hover:underline">
                    Register
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
