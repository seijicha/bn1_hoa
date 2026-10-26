import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import { registerUiComponents } from './core/ui';
import { registerCommonComponents } from './core/commons';
import { registerLayoutComponents } from './core/layout';
import { registerNotificationComponents } from './core/notifications';
import { registerPublicComponents } from './features/public';

registerUiComponents(Alpine);
registerCommonComponents(Alpine);
registerLayoutComponents(Alpine);
registerNotificationComponents(Alpine);
registerPublicComponents(Alpine);
Livewire.start();
