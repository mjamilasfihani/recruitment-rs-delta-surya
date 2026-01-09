<template>
    <div>
        <p>{{ message }}</p>
    </div>
</template>

<script lang="ts">
export default {
    props: {
        message: String,
    },
    mounted: function () {
        console.log("Component mounted.");
    },
};
</script>
