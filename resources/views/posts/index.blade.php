{{-- resources/views/posts/index.blade.php --}}

@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
     <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
               <h1 class="h3 mb-1">Danh sách bài viết</h1>
               <p class="text-muted mb-0">Tổng cộng {{ $posts->total() }} bài viết</p>
          </div>
          <a href="{{ route('posts.create') }}" class="btn btn-primary">
               Viết bài mới
          </a>
     </div>

     <form method="GET" action="{{ route("posts.index") }}">
          <input type="text" name="search" value="{{ request("search") }}" placeholder="Tìm kiếm...">
          <select name="category_id">
               <option value="">Tất cả danh mục</option>
               @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request("category_id") == $cat->id ? "selected" : "" }}>
                         {{ $cat->name }}
                    </option>
               @endforeach
          </select>
          <select name="sort">
               <option value="newest" {{ request("sort") === "newest" ? "selected" : "" }}>Mới nhất</option>
               <option value="popular" {{ request("sort") === "popular" ? "selected" : "" }}>Phổ biến nhất</option>
          </select>
          <button type="submit">Tìm</button>
          <a href="{{ route("posts.index") }}">Xoá filter</a>
     </form>

     @forelse($posts as $post)
          <div class="card mb-3 shadow-sm">
               <div class="card-body">
                    <div class="d-flex justify-content-between align-itemsstart">
                         <div class="grow">
                              <span class="text-muted small">#{{ $loop->iteration }}</span>
                              <h5 class="card-title mt-1">
                                   <a href="{{ route('posts.show', $post->id) }}" class="text-decoration-none text-dark">
                                        {{ $post->title }}
                                   </a>
                              </h5>
                              <p class="card-text text-muted">
                                   {{ Str::limit($post->body, 100) }}
                              </p>
                              <small class="text-muted">
                                   {{ $post->user->name }}
                                   &nbsp;·&nbsp;
                                   {{ $post->created_at->diffForHumans() }}
                              </small>
                         </div>
                         <div class="ms-3">
                              <x-badge :status="$post->status" />
                         </div>
                    </div>
                    <div class="mt-2 pt-2 border-top d-flex gap-2">
                         <a href="{{ route('posts.show', $post->id) }}" class="btn btn-sm btn-outline-primary">Xem</a>
                         <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                         <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline"
                              onsubmit="return confirmDelete('{{ $post->title }}')">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="btn btn-sm btn outline-danger"
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này không?');">
                                   Xóa
                              </button>
                         </form>
                    </div>
               </div>
          </div>
          @if ($loop->last)
               <p class="text-center text-muted small mt-3">
                    — Đã hiển thị tất cả {{ $loop->count }} bài viết —
               </p>
          @endif
     @empty
          <div class="text-center py-5">
               <p class="text-muted fs-4">Chưa có bài viết nào.</p>
               <a href="{{ route('posts.create') }}" class="btn btn-primary mt-2">
                    Viết bài đầu tiên
               </a>
          </div>
     @endforelse

     @foreach ($posts as $post)
          <div class="post-card">
               <h2><a href="{{ route("posts.show", $post) }}">{{ $post->title
                    }}</a></h2>
               <div class="meta">
                    <span>{{ $post->user->name }}</span>
                    <span>{{ $post->published_at?->format('d/m/Y') }}</span>
                    <span>{{ $post->reading_time }}</span> {{-- Accessor --}}
                    <span>{{ $post->comments_count }} bình luận</span> {{--
                    withCount --}}
               </div>
               <p>{{ $post->excerpt }}</p>
               <div class="tags">
                    @foreach ($post->tags as $tag)
                         <span class="tag">{{ $tag->name }}</span>
                    @endforeach
               </div>
          </div>
     @endforeach

     {{ $posts->links() }}

@endsection