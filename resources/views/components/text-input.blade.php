@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' => 'border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300
               focus:border-black dark:focus:border-white focus:ring-0
               rounded-md shadow-sm'
]) }}>