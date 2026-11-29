@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cedarvault provides cataract and implant surgery pathways, glaucoma procedures, cornea cases, oculoplastic scheduling, refractive consults, and coordinated post-op care across the Triangle.</p>
        <div class="grid-3">
            @foreach([
                ['surgical-consult','Surgical Consult','https://images.unsplash.com/photo-1516575150278-77136aed6923?auto=format&fit=crop&w=1600&q=80'],
                ['cataract-implant-pathway','Cataract / Implant Pathway','https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=1600&q=80'],
                ['glaucoma-procedure','Glaucoma Procedure','https://images.unsplash.com/photo-1532187659160-c854f0a88a8f?auto=format&fit=crop&w=1600&q=80'],
                ['cornea-surgery','Cornea Surgery','https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=1600&q=80'],
                ['oculoplastics-case','Oculoplastics Case','https://images.unsplash.com/photo-1532938911079-1b06ac7ceec7?auto=format&fit=crop&w=1600&q=80'],
                ['post-op-pathway','Post-Op Pathway','https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
