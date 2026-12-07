<x-layout>

    <section class="welcome">

        <h1>Welcome to Baan</h1>  

        <p>
        A Collection of Posts .....
        </p>
        
    </section>
   
   
    <div class="container">

    <div class="row mt-2">
        
        @forelse( $posts as $post )
       
        <div class="col-4 post-card mb-3 mr-3 px-0">

            <div class="post-header mb-2 w-100">

                  
                        <h2 class="post-heading p-2">   

                            <a href="{{ route( 'posts.view', $post->id ) }}" 
                                    style="color:white;text-decoration:none;">{{ $post->title }} 
                            @if($post->created_at->gt(now()->subDays(3)))</a>
                                <span class="new-badge">NEW</span>
                            @endif

                        </h2> 

                        @canany( ['update','delete'], $post )

                            <div class="card-actions">
                            @can('update', $post)
                                <a href="{{ route('posts.edit', $post->id  ) }}">
                                    <button class="btn-update">Update</button>
                                </a>
                            @endcan
                            @can('delete', $post)
                            <form action="{{ route('posts.delete', $post->id  ) }}" method="POST">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn-delete"  
                                    onclick="return confirm('Are you sure you want to delete this post?')">
                                    Delete
                                </button>
                            </form>  
                            @endcan
                            </div><!--end of card actions-->       

                        @endcanany       
                                    
            </div><!--end of post-header--> 
            
           
            <div class="post-content text-justify" >
                 @php
                 $content=$post->content;
                      if(strlen($post->content) > 190)   {
                      $content = substr( $post->content, 0, 140 );
                      echo $content." ..... 
                      <a href='/posts/view/$post->id' style='color: #d97706;'>read more</a>";   }
                        
                                       
                 else echo $content;
                  @endphp  
                      </div><!--end of post-content-->

          
        </div><!--end of post-card-->

         @empty

            <p>No posts found.</p>         

        @endforelse   
        
        <br>
        
        
        
    </div> <!-- end of row -->
    {{ $posts->links() }}

    </div> <!-- end of container -->
    
</x-layout>    
