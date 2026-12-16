
<nav class="bg-[#66547C] text-[#FBEBDA] px-4 py-4 shadow-md">
    <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-4">

        <a href="{{ route('courses.index') }}"
           class="text-xl font-bold">
            Training Institute
        </a>

        <div class="flex flex-wrap items-center gap-4 text-sm font-medium">

            <a href="{{ route('courses.index') }}"
               class="hover:text-[#AA87AF]">
                Courses
            </a>

            <a href="{{ route('students.index') }}"
               class="hover:text-[#AA87AF]">
                Students
            </a>

            @guest
                <a href="{{ route('login') }}"
                   class="hover:text-[#AA87AF]">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-[#AA87AF] text-[#FBEBDA] px-4 py-2 rounded-md hover:bg-[#92745B]">
                    Register
                </a>
            @endguest

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="bg-[#92745B] text-white px-4 py-2 rounded-md hover:bg-[#AA87AF] cursor-pointer">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
