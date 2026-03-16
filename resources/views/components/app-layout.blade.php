@props(['title' => null])

@include('layouts.app', ['title' => $title, 'header' => $header ?? null, 'slot' => $slot])
