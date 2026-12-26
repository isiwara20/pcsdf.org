/**
 * Map the speed slider (0–100) onto each effect's old slow / normal / fast values.
 * 0 is the old slow preset, 50 is normal, 100 is fast.
 */
(function (window) {
  'use strict';

  window.faeNormalizeSpeed = function (speed) {
    if (speed === 'slow') {
      return 0;
    }
    if (speed === 'fast') {
      return 100;
    }
    if (speed === 'normal' || speed === '' || speed == null) {
      return 50;
    }
    var value = parseFloat(speed);
    if (isNaN(value)) {
      return 50;
    }
    return Math.max(0, Math.min(100, value));
  };

  window.faeLerpSpeed = function (speed, slow, normal, fast) {
    var position = window.faeNormalizeSpeed(speed);
    if (position <= 50) {
      return slow + (normal - slow) * (position / 50);
    }
    return normal + (fast - normal) * ((position - 50) / 50);
  };

  window.faeLerpSpeedMap = function (speed, slow, normal, fast) {
    var result = {};
    Object.keys(normal).forEach(function (key) {
      result[key] = window.faeLerpSpeed(speed, slow[key], normal[key], fast[key]);
    });
    return result;
  };
})(window);
