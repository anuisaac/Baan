<x-layout>

    <div class="container">
        
        <div class="col-10 bg-purple mx-auto py-2" > 

        <form action="/posts" method="post" class="py-2 w-75 mx-auto">

            <h2 class="heading-purple pb-2">Create a Post</h1>

            @csrf 

            <label name="title" class="flabel font-14" for="title">Title </label> 
            <input type="text" name="title" value="{{ old('title') }}" class="clr-grey finputs font-14 mb-2 p-1 w-75" />   <br>
            @error('title')
                <div class="text-red-500">
                    {{ $message }}
                </div>
             @enderror

            <label name="content" class="flabel font-14" for="content">Content </label>  
            <textarea name="content" class="clr-grey finputs font-14 p-1 w-75" 
                      style="height:150px;" >{{ old('content') }}</textarea><br>
            @error('content')
                <div class="text-red-500">
                    {{ $message }}
                </div>
            @enderror          
            
            <input type="submit" name="create" class="button-orange float-right p-2" value="Create Post"/>

        </form>      
        
        </div>

    </div>

</x-layout>