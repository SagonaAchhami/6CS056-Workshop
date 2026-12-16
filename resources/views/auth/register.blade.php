
<x-layouts.app title="User Registration">

    <div class="max-w-md mx-auto mt-8">

        <div class="bg-white rounded-lg shadow-sm border border-[#AA87AF] p-6">

            <h2 class="text-2xl font-bold text-[#66547C] mb-6 text-center">
                User Registration
            </h2>

            @if($errors->any())
                <div class="bg-red-100 text-red-700 border border-red-300 px-4 py-3 rounded-md mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-[#66547C] font-medium mb-2">
                        Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="w-full px-4 py-2 border border-[#AA87AF] rounded-md bg-white text-[#66547C] focus:outline-none focus:ring-2 focus:ring-[#66547C]"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block text-[#66547C] font-medium mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="w-full px-4 py-2 border border-[#AA87AF] rounded-md bg-white text-[#66547C] focus:outline-none focus:ring-2 focus:ring-[#66547C]"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block text-[#66547C] font-medium mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="w-full px-4 py-2 border border-[#AA87AF] rounded-md bg-white text-[#66547C] focus:outline-none focus:ring-2 focus:ring-[#66547C]"
                        required
                    >
                </div>

                <div class="mb-5">
                    <label class="block text-[#66547C] font-medium mb-2">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="w-full px-4 py-2 border border-[#AA87AF] rounded-md bg-white text-[#66547C] focus:outline-none focus:ring-2 focus:ring-[#66547C]"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#66547C] text-[#FBEBDA] px-5 py-2 rounded-md hover:bg-[#92745B] cursor-pointer">
                    Register
                </button>
            </form>

            <p class="mt-5 text-center text-[#66547C]">
                Already have an account?
                <a href="{{ route('login') }}"
                    class="text-[#92745B] font-semibold hover:underline">
                    Login here
                </a>
            </p>

        </div>

    </div>

</x-layouts.app>
