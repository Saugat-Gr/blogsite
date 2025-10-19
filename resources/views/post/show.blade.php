<x-app-layout>




    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">

                <h1 class="text-2xl mb-4">{{ $post->title }}</h1>

                {{--  User Avatar Section --}}
                <div class="flex gap-4">

                    <x-user-avatar :user="$post->user" />

                    <div>
                        <div class="flex  flex-col">
                            <a class="hover:underline"
                                href="{{ route('profile.show', $post->user) }}">{{ $post->user->name }}</a>


                            {{-- dd(auth()->user()) --}}
                            @if (auth()->user() && auth()->user()->id !== $post->user->id)
                                {{-- 
                                <a href="#" class="text-emerald-500">Follow</a> --}}

                                <div x-data="{
                                    following: {{ $post->user->isFollowedBy(auth()->user()) ? 'true' : 'false' }},
                                    followersCount: {{ $post->user->followers()->count() }},
                                    follow() {
                                        this.following = !this.following
                                        axios.post('/follow/{{ $post->user->id }}')
                                            .then(res => {
                                                console.log(res.data)
                                                this.followersCount = res.data.followers
                                            })
                                            .catch(err => {
                                                console.log(err);
                                            });
                                    }
                                }" class="">
                                    @if (auth()->user() && auth()->user()->id !== $post->user->id)
                                        <div class="">
                                            <a @click="follow()" class="text-emerald-500 cursor-pointer"
                                                x-text="following ? 'Unfollow' : 'Follow'"
                                                :class="following ? 'text-red-600' : 'text-emerald-600'">

                                            </a>
                                        </div>
                                    @endif

                                </div>
                            @elseif (!auth()->user())
                                <a href="#" class="text-emerald-500 pointer-events-none cursor-not-allowed"
                                    title="You Should Login First">Follow</a>
                            @endif
                        </div>

                        <div class="flex gap-2 text-sm text-gray-500">

                            {{ $post->readTime() }} min read &middot;

                            {{ $post->created_at->format('M d, Y') }}
                        </div>

                    </div>

                </div>
                @if ($post->user_id === Auth::id())
                    <div class="mt-8 border-b py-4 border-t border-gray-200">
                        <x-primary-button href="{{ route('post.edit', $post) }}">
                            Edit Post
                        </x-primary-button>

                        <form class="inline-block" action="{{ route('post.destroy', $post->slug) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>
                                Delete Post
                            </x-danger-button>
                        </form>
                    </div>
                @endif



                {{-- Clap Section --}}
                <div class="">
                    <x-clap-button :post="$post" />
                </div>

                <div class="mt-8">
                    <img src="{{ $post->imageUrl('') }}" alt="{{ $post->title }}" class="w-full">


                    <div class="mt-4">
                        {{ $post->content }}
                    </div>
                </div>

                <div class="mt-8">
                    <span class="px-4 py-2 bg-gray-200 rounded-xl">
                        {{ $post->category->name }}
                    </span>
                    <x-clap-button :post="$post" />
                </div>

            </div>
        </div>
</x-app-layout>
