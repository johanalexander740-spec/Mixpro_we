<form class="quote-form" id="cotizacion" method="post" action="{{ route('quotes.store') }}" aria-label="Solicitar cotización">
    @csrf
    <label class="field">Nombre
        <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="150">
        @error('name')<span class="form-error">{{ $message }}</span>@enderror
    </label>
    <label class="field">Empresa
        <input type="text" name="company" value="{{ old('company') }}" autocomplete="organization" maxlength="180">
        @error('company')<span class="form-error">{{ $message }}</span>@enderror
    </label>
    <label class="field">Correo
        <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="190">
        @error('email')<span class="form-error">{{ $message }}</span>@enderror
    </label>
    <label class="field">Teléfono / WhatsApp
        <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="40">
        @error('phone')<span class="form-error">{{ $message }}</span>@enderror
    </label>
    <label class="field field--wide">Producto de interés
        <select name="product_interest">
            <option value="">Selecciona un producto</option>
            @foreach ($products as $product)
                <option value="{{ $product->code }}" @selected(old('product_interest', request()->query('producto')) === $product->code)>{{ $product->category ?: $product->name }}</option>
            @endforeach
            <option value="Aún no sé, necesito asesoría" @selected(old('product_interest', request()->query('producto')) === 'Aún no sé, necesito asesoría')>Aún no sé, necesito asesoría</option>
        </select>
        @error('product_interest')<span class="form-error">{{ $message }}</span>@enderror
    </label>
    <label class="field field--wide">¿Qué estás fabricando?
        <textarea name="application" rows="3" maxlength="2000">{{ old('application') }}</textarea>
        @error('application')<span class="form-error">{{ $message }}</span>@enderror
    </label>
    <div class="form-actions">
        <button class="btn btn--accent" type="submit">Enviar solicitud</button>
    </div>
    @if (session('quote_sent'))
        <p class="form-feedback" role="status" aria-live="polite">{{ session('quote_sent') }}</p>
    @endif
</form>
