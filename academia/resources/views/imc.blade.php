<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Calcule seu Índice de Massa Corporal com a calculadora da Academia VORTEX.">
    <title>Calculadora de IMC | VORTEX</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <section class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl shadow-slate-900/10 sm:p-8">
            <p class="mb-2 text-sm font-semibold uppercase tracking-[0.2em] text-rose-500">Academia VORTEX</p>
            <h1 class="mb-2 text-3xl font-bold tracking-tight text-slate-800">Calculadora de IMC</h1>
            <p class="mb-7 text-sm leading-6 text-slate-500">
                Informe seu peso e sua altura para descobrir seu Índice de Massa Corporal.
            </p>

            <a href="{{ route('home') }}" class="mb-6 inline-flex items-center text-sm font-semibold text-rose-600 transition hover:text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:ring-offset-2">
                Voltar para a VORTEX
            </a>

            @if ($resultado)
                <div class="mb-6 rounded-xl border border-rose-100 bg-rose-50 p-5 text-center" role="status" aria-live="polite">
                    <p class="text-sm font-medium text-slate-600">Seu resultado</p>
                    <p class="my-1 text-4xl font-bold text-rose-600">{{ $resultado['imc'] }}</p>
                    <p class="font-semibold text-slate-800">{{ $resultado['classificacao'] }}</p>
                </div>
            @endif

            <form action="{{ route('imc.calculate') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="peso" class="mb-2 block text-sm font-semibold text-slate-700">Peso (kg)</label>
                    <input
                        id="peso"
                        name="peso"
                        type="number"
                        min="1"
                        max="500"
                        step="0.1"
                        inputmode="decimal"
                        value="{{ old('peso', $resultado['peso'] ?? '') }}"
                        required
                        @error('peso') aria-invalid="true" aria-describedby="peso-error" @enderror
                        class="w-full rounded-lg border border-slate-300 px-3 py-3 text-slate-800 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100"
                    >
                    @error('peso')
                        <p id="peso-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="altura" class="mb-2 block text-sm font-semibold text-slate-700">Altura (m)</label>
                    <input
                        id="altura"
                        name="altura"
                        type="number"
                        min="0.5"
                        max="2.5"
                        step="0.01"
                        inputmode="decimal"
                        value="{{ old('altura', $resultado['altura'] ?? '') }}"
                        required
                        @error('altura') aria-invalid="true" aria-describedby="altura-error" @enderror
                        class="w-full rounded-lg border border-slate-300 px-3 py-3 text-slate-800 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100"
                    >
                    @error('altura')
                        <p id="altura-error" class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-rose-500 px-4 py-3 font-semibold text-white transition hover:bg-rose-600 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:ring-offset-2"
                >
                    Calcular
                </button>
            </form>

            <p class="mt-6 text-xs leading-5 text-slate-500">
                O IMC é uma estimativa para adultos e não substitui a avaliação de um profissional de saúde.
            </p>
        </section>
    </main>
</body>
</html>
