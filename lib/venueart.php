<?php
/**
 * Turns a photo of the venue into a soft watercolour on cream paper with a deckled edge.
 * Runs on the server with Imagick, so it costs nothing per couple. Returns JPEG bytes, or null.
 */
function venue_watercolour(string $src): ?string
{
    if (!class_exists('Imagick')) return null;
    try {
        $im = new Imagick($src);
        $im->setIteratorIndex(0);
        $im = $im->getImage();
        if (method_exists($im, 'autoOrient')) $im->autoOrient();
        $im->setImageColorspace(Imagick::COLORSPACE_SRGB);
        $im->setImageAlphaChannel(Imagick::ALPHACHANNEL_REMOVE);
        $im->thumbnailImage(1100, 1100, true);
        $w = $im->getImageWidth(); $h = $im->getImageHeight();
        if ($w < 200 || $h < 200) return null;
        $Q = Imagick::getQuantum();

        $orig = clone $im;
        // 1. flatten detail into soft washes of colour
        // (median, not kuwahara: kuwahara leaves hard blotches on ImageMagick 7)
        $im->statisticImage(Imagick::STATISTIC_MEDIAN, 5, 5);
        $im->blurImage(0, .6);
        $im->modulateImage(104, 88, 100);
        $im->sigmoidalContrastImage(true, 2.5, $Q * .5);

        // 2. pencil lines from the edges of the photo
        // from the photo itself, softened, so only the main shapes get a line (not every blob of the wash)
        $ed = $orig;
        $ed->transformImageColorspace(Imagick::COLORSPACE_GRAY);
        $ed->blurImage(0, 2);
        $ed->edgeImage(1);
        $ed->negateImage(false);
        $ed->levelImage($Q * .7, 1.0, $Q);
        // faint: a line is at most a light pencil stroke, never a black outline
        $ed->evaluateImage(Imagick::EVALUATE_MULTIPLY, .3);
        $ed->evaluateImage(Imagick::EVALUATE_ADD, $Q * .7);
        $ed->transformImageColorspace(Imagick::COLORSPACE_SRGB);
        $im->compositeImage($ed, Imagick::COMPOSITE_MULTIPLY, 0, 0);
        $ed->clear();

        // 3. paper grain, kept faint
        $n = new Imagick();
        $n->newPseudoImage((int)ceil($w / 2), (int)ceil($h / 2), 'xc:gray50');
        $n->addNoiseImage(Imagick::NOISE_GAUSSIAN);
        $n->resizeImage($w, $h, Imagick::FILTER_GAUSSIAN, 1.2);
        $n->transformImageColorspace(Imagick::COLORSPACE_GRAY);
        $n->evaluateImage(Imagick::EVALUATE_MULTIPLY, .4);
        $n->evaluateImage(Imagick::EVALUATE_ADD, $Q * .78);
        $n->transformImageColorspace(Imagick::COLORSPACE_SRGB);
        $im->compositeImage($n, Imagick::COMPOSITE_MULTIPLY, 0, 0);
        $n->clear();

        // 4. a warm wash over everything
        $t = new Imagick();
        $t->newImage($w, $h, new ImagickPixel('#d8b37a'));
        $t->setImageAlphaChannel(Imagick::ALPHACHANNEL_SET);
        $t->evaluateImage(Imagick::EVALUATE_MULTIPLY, .07, Imagick::CHANNEL_ALPHA);
        $im->compositeImage($t, Imagick::COMPOSITE_OVER, 0, 0);
        $t->clear();

        // 5. the paint fades out unevenly at the edges, like a real wash
        $m = new Imagick();
        $m->newImage($w, $h, new ImagickPixel('black'));
        $dr = new ImagickDraw();
        $dr->setFillColor(new ImagickPixel('white'));
        $ix = (int)round($w * .06); $iy = (int)round($h * .06);
        $dr->rectangle($ix, $iy, $w - $ix, $h - $iy);
        $m->drawImage($dr);
        $m->blurImage(0, max(12, min($w, $h) * .035));
        $nz = new Imagick();
        $nz->newPseudoImage((int)ceil($w / 12), (int)ceil($h / 12), 'xc:gray50');
        $nz->addNoiseImage(Imagick::NOISE_GAUSSIAN);
        $nz->resizeImage($w, $h, Imagick::FILTER_GAUSSIAN, 1);
        $nz->transformImageColorspace(Imagick::COLORSPACE_GRAY);
        $m->compositeImage($nz, Imagick::COMPOSITE_MULTIPLY, 0, 0);
        $nz->clear();
        $m->levelImage($Q * .18, 1.0, $Q * .46);
        $m->setImageAlphaChannel(Imagick::ALPHACHANNEL_COPY);

        $im->setImageAlphaChannel(Imagick::ALPHACHANNEL_SET);
        $im->compositeImage($m, Imagick::COMPOSITE_DSTIN, 0, 0);
        $m->clear();

        $out = new Imagick();
        $out->newImage($w, $h, new ImagickPixel('#f7f0e3'));
        $out->compositeImage($im, Imagick::COMPOSITE_OVER, 0, 0);
        $im->clear();
        $out->setImageFormat('jpeg');
        $out->setImageCompressionQuality(84);
        $out->stripImage();
        $b = $out->getImageBlob();
        $out->clear();
        return strlen($b) > 1000 ? $b : null;
    } catch (Throwable $e) {
        error_log('venue_watercolour: ' . $e->getMessage());
        return null;
    }
}
