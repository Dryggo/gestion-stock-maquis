 @if ($errors->any())
     <div class="alerte alerte-erreur">
         @foreach ($errors->all() as $erreur)
             <p>{{ $erreur }}</p>
         @endforeach
     </div>
 @endif
