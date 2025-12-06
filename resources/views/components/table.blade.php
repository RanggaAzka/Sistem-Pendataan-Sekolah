<div class="bg-white p-4 rounded shadow">
    <table class="w-full table-auto">
        <thead class="bg-gray-100">
            <tr>
                {{ $head }}
            </tr>
        </thead>
        <tbody>
            {{ $body }}
        </tbody>
    </table>

    <div class="mt-4">
        {{ $pagination }}
    </div>
</div>
