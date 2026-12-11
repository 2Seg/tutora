<script lang="ts" setup>
import type { PopoverContentProps } from 'reka-ui';
import type { HTMLAttributes } from 'vue';
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover';
import { Sheet, SheetContent, SheetTitle, SheetTrigger } from '@/components/ui/sheet';
import { useIsMobile } from '@/composables/useIsMobile';

defineOptions({ inheritAttrs: false });

const props = defineProps<{
    title: string;
    popoverClass?: HTMLAttributes['class'];
    align?: PopoverContentProps['align'];
    side?: PopoverContentProps['side'];
    collisionPadding?: PopoverContentProps['collisionPadding'];
}>();

const open = defineModel<boolean>('open', { default: false });
const isMobile = useIsMobile();
</script>

<template>
    <Sheet v-if="isMobile" v-model:open="open">
        <SheetTrigger as-child>
            <slot name="trigger" />
        </SheetTrigger>

        <SheetContent class="max-h-[85dvh] gap-3 overflow-y-auto rounded-t-2xl p-4" side="bottom" v-bind="$attrs">
            <SheetTitle as-child>
                <h2>{{ props.title }}</h2>
            </SheetTitle>
            <slot />
        </SheetContent>
    </Sheet>

    <Popover v-else v-model:open="open">
        <PopoverTrigger as-child>
            <slot name="trigger" />
        </PopoverTrigger>

        <PopoverContent
            :align="props.align"
            :class="props.popoverClass"
            :collision-padding="props.collisionPadding"
            :side="props.side"
            v-bind="$attrs"
        >
            <h2>{{ props.title }}</h2>
            <slot />
        </PopoverContent>
    </Popover>
</template>
