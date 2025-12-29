<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-danger transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
