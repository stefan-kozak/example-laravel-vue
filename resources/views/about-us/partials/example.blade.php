<div id='about-us'>
    <about-us-example v-slot='{ visible, toggleVisible }'>
        <div style='color: skyblue;'>
            Is visible: @{{ visible }}
        </div>

        <button style='background: skyblue; color: white; padding: 0.5rem 3rem; border-radius: 1rem;' @click='toggleVisible()'>
            Toggle
        </button>
    </about-us-example>
</div>
