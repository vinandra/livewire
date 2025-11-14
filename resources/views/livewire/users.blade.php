<div class="w-1/2 m-auto my-10">

    <div class="py-2">
        <div class="mx-auto">
            <h2 class="mt-10 text-center text-2xl/9 font-bold tracking-tight text-black">Create new user</h2>
        </div>
        @if (session('message'))
            <div class="p-4 mt-4 mb-4 text-sm text-green-500 rounded-lg bg-green-50 ">
                <span class="font-medium"> susscess alert!</span> {{ session('message') }}
            </div>
        @endif


        <div class="mt-4 sm:mx-auto sm:w-full">
            <form wire:submit='createNewUser' action="#" method="POST" class="space-y-6">
                <div>
                    <label for="name" class="block text-sm/6 font-medium text-black-100">Name</label>
                    <div class="mt-2">
                        <input wire:model='name' id="name" type="text" name="name" autocomplete="name"
                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-black outline-1 -outline-offset-1 outline-black/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                        @error('name')
                            <p class="mt-2.5 text-xs text-red-600 dark:text-red-500"><span class="font-medium">Oh,
                                    error!</span> {{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm/6 font-medium text-black-100">Email address</label>
                    <div class="mt-2">
                        <input wire:model='email' id="email" type="email" name="email" autocomplete="email"
                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-black outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                        @error('email')
                            <p class="mt-2.5 text-ss text-fg-danger-strong"><span class="font-medium">Oh, snapp!</span> Some
                                error message.</p>
                        @enderror
                    </div>

                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm/6 font-medium text-black-100">Password</label>

                    </div>
                    <div class="mt-2">
                        <input wire:model='password' id="password" type="password" name="password"
                            autocomplete="current-password"
                            class="block w-full rounded-md bg-white/5 px-3 py-1.5 text-base text-black outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500 sm:text-sm/6" />
                    </div>
                </div>

                <div>
                    <button wire:click.prevent='createNewUser'
                        class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">create
                        new user</button>
                </div>
            </form>
        </div>
    </div>

    <hr class="border my-5">
    <h2 class="text-2xl font-semibold mb-2">User List</h2>
    <ul class="list-disc">
        @foreach ($users as $user)
            <li>{{ $user->name }}</li>
        @endforeach
    </ul>
</div>
