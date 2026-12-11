<script lang="ts" setup>
import { usePreferredReducedMotion } from '@vueuse/core';
import { onBeforeUnmount, ref, watch } from 'vue';

type Speaker = 'teacher' | 'student';

const messages: { key: string; speaker: Speaker }[] = [
    { key: 'student_greeting', speaker: 'student' },
    { key: 'teacher_congratulations', speaker: 'teacher' },
    { key: 'student_thanks', speaker: 'student' },
    { key: 'teacher_next_step', speaker: 'teacher' },
    { key: 'student_booked', speaker: 'student' },
];

const delayBeforeFirstMessageInMs = 2200;
const delayBetweenMessagesInMs = 1100;
const completeConversationDisplayInMs = 4500;

const visibleMessageCount = ref(0);
const preferredMotion = usePreferredReducedMotion();
let nextStepTimeout: ReturnType<typeof setTimeout> | undefined;

function delayBeforeNextStep(): number {
    if (visibleMessageCount.value === 0) {
        return delayBeforeFirstMessageInMs;
    }

    if (visibleMessageCount.value === messages.length) {
        return completeConversationDisplayInMs;
    }

    return delayBetweenMessagesInMs;
}

function scheduleNextStep(): void {
    nextStepTimeout = setTimeout(() => {
        visibleMessageCount.value = visibleMessageCount.value === messages.length ? 0 : visibleMessageCount.value + 1;
        scheduleNextStep();
    }, delayBeforeNextStep());
}

function stopConversation(): void {
    clearTimeout(nextStepTimeout);
}

watch(
    preferredMotion,
    (motion) => {
        stopConversation();

        if (motion === 'reduce') {
            visibleMessageCount.value = messages.length;

            return;
        }

        visibleMessageCount.value = 0;
        scheduleNextStep();
    },
    { immediate: true },
);

onBeforeUnmount(stopConversation);
</script>

<template>
    <ol :aria-label="$t('home.conversation.label')" class="flex w-full max-w-sm flex-col gap-4">
        <li
            v-for="(message, index) in messages"
            :key="message.key"
            :class="[
                'chat-bubble',
                `chat-bubble--${message.speaker}`,
                { 'chat-bubble--visible': index < visibleMessageCount },
            ]"
        >
            {{ $t(`home.conversation.${message.key}`) }}
        </li>
    </ol>
</template>

<style scoped>
.chat-bubble {
    position: relative;
    max-width: 85%;
    padding: 0.75rem 1rem;
    border-radius: 1rem;
    font-size: 0.95rem;
    line-height: 1.4;
    box-shadow: 0 10px 25px -12px rgb(106 80 177 / 0.45);
    opacity: 0;
    filter: blur(10px);
    transform: translateY(0.75rem) scale(0.8);
    transition:
        opacity 1s ease,
        filter 1s ease,
        transform 1s ease;
}

.chat-bubble--visible {
    opacity: 1;
    filter: blur(0);
    transform: translateY(0) scale(1);
    transition:
        opacity 0.4s ease,
        transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.chat-bubble::after {
    content: '';
    position: absolute;
    bottom: -0.6rem;
    width: 0.9rem;
    height: 0.9rem;
    background: inherit;
}

.chat-bubble--teacher {
    align-self: flex-start;
    background: #6a50b1;
    color: #fff;
    transform-origin: bottom left;
}

.chat-bubble--teacher::after {
    left: 1.25rem;
    clip-path: polygon(0 0, 100% 0, 0 100%);
}

.chat-bubble--student {
    align-self: flex-end;
    background: #c6baea;
    color: #2e2160;
    transform-origin: bottom right;
}

.chat-bubble--student::after {
    right: 1.25rem;
    clip-path: polygon(0 0, 100% 0, 100% 100%);
}

@media (prefers-reduced-motion: reduce) {
    .chat-bubble {
        transition: none;
    }
}
</style>
