/**
 * List — General inspector: the shared LayoutInspector panels plus this
 * block's Display Settings body.
 */

import LayoutInspector from '../shared/inspector';
import { DisplaySettings } from './displaySettings';

const Inspector = (props) => <LayoutInspector {...props} DisplaySettings={DisplaySettings} />;

export default Inspector;
