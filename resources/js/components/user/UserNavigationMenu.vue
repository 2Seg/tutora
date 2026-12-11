<script lang="ts" setup>
import {
    NavigationMenu,
    NavigationMenuItem,
    NavigationMenuLink,
    NavigationMenuList,
} from '@/components/ui/navigation-menu';
import { Link } from '@inertiajs/vue3';
import { useUserNavigation } from '@/composables/navigation/useUserNavigation';

const { items, isActive } = useUserNavigation();
</script>

<template>
    <NavigationMenu>
        <NavigationMenuList>
            <NavigationMenuItem v-for="item in items" :key="item.key">
                <NavigationMenuLink :active="isActive(item)" as-child>
                    <Link :href="item.href" class="flex flex-row items-center gap-2">
                        <component :is="item.icon" />
                        <span class="sr-only sm:not-sr-only">{{ item.label }}</span>
                    </Link>
                </NavigationMenuLink>
            </NavigationMenuItem>
        </NavigationMenuList>
    </NavigationMenu>
</template>
