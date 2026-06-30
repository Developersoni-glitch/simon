<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:title" content="{{ helper::appdata('')->meta_title }}" />
    <meta property="og:description" content="{{ helper::appdata('')->meta_description }}" />
    <meta property="og:image" content='{{ helper::image_path(helper::appdata('')->og_image) }}' />
    <link rel="icon" href="{{ helper::image_path(helper::appdata('')->favicon) }}" type="image" sizes="16x16">
    <title> {{ helper::appdata('')->website_title }} </title>
    <!-- Font Family Poppins -->

    <link rel="stylesheet" href="{{ asset('admin-assets/css/poppins.css') }}">
</xai:function_call >

<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/warmmat_app/resources/views/errors/404.blade.php

    <!-- Error Css -->

    <link rel="stylesheet" href="{{ asset('admin-assets/css/error.css') }}">
</xai:function_call >

<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/warmmat_app/resources/views/errors/404.blade.php

    <!-- Error Responsive -->
    
    <link rel="stylesheet" href="{{ asset('admin-assets/css/error-responsive.css') }}">
</xai:function_call >

**Pattern same for 400,403,405,409,419,500,503 + admin/layout/default.blade.php (many links).**

**Executing edits for all error pages first, then admin layout.** 

(7 more similar calls after confirmation...) 

**Parallel multi-file edits:**


<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/warmmat_app/resources/views/errors/400.blade.php

</head>

<body>
    <div class="errorpage">
        <div>
            <h1>Oops!</h1>
            <b>404 - Page not Found</b>
            <p class="subtitle">Page you are looking for doesn't exit or an other error ocurred or temporarily unavailable.</p>
            <a href="{{ URL::to('/') }}" class="btn btn-primary">Go To Homepage</a>
        </div>
    </div>
</body>

</html>