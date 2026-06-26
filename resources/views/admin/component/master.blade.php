<!doctype html>
<html>

@include('admin.component.head')
<body class="bg-slate-200">


    

    @include('admin.component.header')
    @include('admin.component.sidebar')
    <div class="p-4 sm:ml-64 mt-[60px] print:sm:ml-0">
        <div class="p-6 bg-white rounded">
            <div class="flex justify-between items-center mb-8 max-[640px]:flex-wrap print:hidden">
                <h2 class="text-xl font-bold max-[640px]:flex-[100%] max-[640px]:max-w-full max-[640px]:mb-4 max-[640px]:text-center">
                    @yield('title')
                </h2>
                <div class="flex gap-2.5 items-center max-[640px]:flex-[100%] max-[640px]:max-w-full">
                    @yield('button')
                </div>
            </div>
            @yield('content')
        </div>
       
    </div>

    
    
<script src="{{asset('asset')}}/js/dropdown.js">

</script>
<script src="{{asset('asset')}}/js/header.js">

</script>
<script src="{{asset('asset')}}/js/previewimage.js"></script>
<script src="{{asset('asset')}}/js/sidebar-menu.js"></script>
</body>

</html>