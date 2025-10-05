<?php

use function Livewire\Volt\{state, mount};

state(['word']);

mount(function () {
    $this->word_reverse = strrev($this->word);
});

?>

<div>
    <h1>元の文字</h1>
    <p>{{$word}}</p>
    <h1>反転後</h1>
    <P>{{ $this->word_reverse }}</P>
</div>
