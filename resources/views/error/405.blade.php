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
<parameter name="path">c:/xampp/htdocs/warmmat_app/resources/views/errors/405.blade.php

    <!-- Error Css -->

    <link rel="stylesheet" href="{{ asset('admin-assets/css/error.css') }}">
</xai:function_call >

<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/warmmat_app/resources/views/errors/405.blade.php

    <!-- Error Responsive -->
    
    <link rel="stylesheet" href="{{ asset('admin-assets/css/error-responsive.css') }}">
</xai:function_call >

<xai:function_call name="edit_file">
<parameter name="path">c:/xampp/htdocs/warmmat_app/resources/views/errors/409.blade.php

</head>

<body>
    <div class="errorpage">
        <div>
            <h1>Oops!</h1>
            <b>405 - An Error Occurred</b>
            <p class="subtitle">Something is broken. Please let us know what you were doing when this error occurred. We will fix it as
                            soon as possible.</p>
            <a href="{{ URL::to('/') }}" class="btn btn-primary">Go To Homepage</a>
        </div>
    </div>
</body>

</html>