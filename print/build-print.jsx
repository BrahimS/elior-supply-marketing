// Dotalix print materials — business card + A5 flyer
#targetengine "session"

for (var d = app.documents.length - 1; d >= 0; d--) {
  var dn = app.documents[d].name;
  if (dn.indexOf("Dotalix-") === 0) app.documents[d].close(SaveOptions.NO);
}

var ROOT = "/Users/bs/Desktop/elior-supply-marketing";
var OUT = ROOT + "/print";
var MARK_NAVY = ROOT + "/design/id/dotalix-mark.svg";
var MARK_WHITE = ROOT + "/print/assets/dotalix-mark-white.svg";

// ---------- helpers ----------
function findFont(want) {
  var f = app.fonts.itemByName(want);
  if (f.isValid) return f;
  var all = app.fonts.everyItem().name;
  for (var i = 0; i < all.length; i++) {
    if (String(all[i]).toLowerCase().indexOf("futura") >= 0) return app.fonts[i];
  }
  return app.fonts.itemByName("Helvetica\tRegular");
}
var F_MED = findFont("Futura\tMedium");
var F_BOLD = findFont("Futura\tBold");
var F_LIGHT = findFont("Futura\tLight");

function cmyk(doc, name, v) {
  var c = doc.colors.itemByName(name);
  if (!c.isValid) {
    c = doc.colors.add({ name: name, model: ColorModel.PROCESS, space: ColorSpace.CMYK, colorValue: v });
  }
  return c;
}

function setupDoc(name, w, h, nPages) {
  var doc = app.documents.add();
  doc.viewPreferences.horizontalMeasurementUnits = MeasurementUnits.MILLIMETERS;
  doc.viewPreferences.verticalMeasurementUnits = MeasurementUnits.MILLIMETERS;
  var dp = doc.documentPreferences;
  dp.properties = {
    pageWidth: w + "mm", pageHeight: h + "mm", facingPages: false,
    pagesPerDocument: nPages,
    documentBleedUniformSize: true, documentBleedTopOffset: "3mm"
  };
  doc.pages.everyItem().marginPreferences.properties =
    { top: 0, bottom: 0, left: 0, right: 0, columnCount: 1, columnGutter: 0 };
  return doc;
}

function palette(doc) {
  return {
    night: cmyk(doc, "Dotalix Night", [75, 45, 0, 75]),
    blue: cmyk(doc, "Dotalix Blue", [78, 40, 0, 35]),
    gold: cmyk(doc, "Dotalix Gold", [0, 20, 64, 9]),
    teal: cmyk(doc, "Dotalix Teal", [72, 5, 0, 70]),
    grey: cmyk(doc, "Dotalix Grey", [26, 18, 0, 51]),
    white: doc.swatches.item("Paper"),
    none: doc.swatches.item("None")
  };
}

function rect(page, bounds, fill, noneSwatch) {
  var r = page.rectangles.add({ geometricBounds: bounds });
  r.properties = { fillColor: fill, strokeWeight: 0, strokeColor: noneSwatch };
  return r;
}

function place(page, doc, bounds, filePath) {
  var r = page.rectangles.add({ geometricBounds: bounds });
  r.properties = { fillColor: doc.swatches.item("None"), strokeWeight: 0 };
  r.place(File(filePath));
  r.fit(FitOptions.PROPORTIONALLY);
  r.fit(FitOptions.CENTER_CONTENT);
  return r;
}

function tx(page, bounds, lines, font, size, color, align, opts) {
  opts = opts || {};
  var t = page.textFrames.add({ geometricBounds: bounds });
  t.textFramePreferences.properties = {
    autoSizingType: AutoSizingTypeEnum.OFF,
    verticalJustification: opts.vj || VerticalJustification.CENTER_ALIGN,
    ignoreTextWrap: true,
    firstBaselineOffset: FirstBaseline.ASCENT_OFFSET
  };
  t.contents = lines.join("\r");
  var ps = t.paragraphs.everyItem();
  ps.properties = {
    appliedFont: font, pointSize: size, fillColor: color,
    justification: align || Justification.LEFT_ALIGN,
    leading: opts.leading || size * 1.25,
    hyphenation: false
  };
  if (opts.tracking) ps.tracking = opts.tracking;
  return t;
}

function exportPdf(doc, name) {
  var f = File(OUT + "/" + name);
  var preset = app.pdfExportPresets.itemByName("[PDF/X-4]");
  if (!preset.isValid) preset = app.pdfExportPresets.itemByName("[High Quality Print]");
  doc.exportFile(ExportFormat.PDF_TYPE, f, false, preset);
}

// ---------- business card 85x55 + 3mm bleed, recto/verso ----------
function buildCard() {
  var doc = setupDoc("carte", 85, 55, 2);
  var C = palette(doc);

  // RECTO — navy, white lockup
  var p = doc.pages[0];
  rect(p, [-3, -3, 58, 88], C.night, C.none);
  place(p, doc, [9, 38, 20, 47.6], MARK_WHITE);              // mark 11mm tall, centered
  tx(p, [19, 0, 33, 85], ["otalix"], F_MED, 27, C.white, Justification.CENTER_ALIGN);
  tx(p, [33, 0, 41, 85], ["COMMANDER - TRAITER - SUIVRE"], F_MED, 5.4, C.gold,
     Justification.CENTER_ALIGN, { tracking: 80 });

  // VERSO — white, contact block
  p = doc.pages[1];
  rect(p, [-3, -3, 58, 88], doc.swatches.item("Paper"), C.none);
  place(p, doc, [10, 8, 21, 17.6], MARK_NAVY);               // mark top-left
  tx(p, [10.5, 20, 15.5, 78], ["Brahim Sourny"], F_BOLD, 10, C.night);
  tx(p, [15.5, 20, 20, 78], ["Fondateur"], F_MED, 6.5, C.grey);
  rect(p, [23.5, 8, 24.2, 77], C.gold, C.none);                       // hairline
  tx(p, [27, 8, 47, 77],
     ["bsourny@gmail.com", "www.dotalix.fr", "", "Dotations & commandes hospitalières"],
     F_MED, 6.8, C.night, Justification.LEFT_ALIGN,
     { leading: 10, vj: VerticalJustification.TOP_ALIGN });

  doc.save(File(OUT + "/Dotalix-carte-de-visite.indd"));
  exportPdf(doc, "Dotalix-carte-de-visite.pdf");
  return doc;
}

// ---------- flyer A5 + 3mm bleed ----------
function buildFlyer() {
  var doc = setupDoc("flyer", 148, 210, 1);
  var C = palette(doc);
  var p = doc.pages[0];

  // navy header band
  rect(p, [-3, -3, 76, 151], C.night, C.none);
  place(p, doc, [15, 68, 27, 80], MARK_WHITE);               // mark 12mm
  tx(p, [27, 0, 41, 148], ["otalix"], F_MED, 30, C.white, Justification.CENTER_ALIGN);
  tx(p, [41, 0, 49, 148], ["COMMANDER - TRAITER - SUIVRE"], F_MED, 7, C.gold,
     Justification.CENTER_ALIGN, { tracking: 60 });

  // headline — navy then gold second line
  var h = tx(p, [84, 16, 110, 132],
     ["Vos dotations hospitalières,", "de la commande à la facturation."],
     F_BOLD, 17, C.night, Justification.CENTER_ALIGN, { leading: 19 });
  h.paragraphs[1].fillColor = C.gold;

  // lead
  tx(p, [114, 20, 128, 128],
     ["Reliez les équipes soignantes, la cuisine centrale et la diététique",
      "dans un même outil : commandes, préparation, suivi et exports de",
      "facturation."],
     F_MED, 9, C.grey, Justification.CENTER_ALIGN, { leading: 12, vj: VerticalJustification.TOP_ALIGN });

  // bullets
  var bullets = [
    "Commandes centralisées pour les équipes soignantes",
    "Préparation et production en cuisine centrale",
    "Suivi diététique, traçabilité et exports de facturation"
  ];
  var y = 138;
  for (var i = 0; i < bullets.length; i++) {
    rect(p, [y + 2.6, 22, y + 4.6, 24], C.gold, C.none);             // square marker
    tx(p, [y, 28, y + 8, 130], [bullets[i]], F_MED, 9.5, C.night,
       Justification.LEFT_ALIGN, { vj: VerticalJustification.TOP_ALIGN });
    y += 10.5;
  }

  // gold CTA band
  rect(p, [178, -3, 213, 151], C.gold, C.none);
  tx(p, [183, 0, 193, 148], ["Demandez votre démonstration"], F_BOLD, 12, C.night,
     Justification.CENTER_ALIGN);
  tx(p, [193, 0, 202, 148], ["www.dotalix.fr   •   support@dotalix.fr"], F_MED, 8,
     C.night, Justification.CENTER_ALIGN);

  doc.save(File(OUT + "/Dotalix-flyer-A5.indd"));
  exportPdf(doc, "Dotalix-flyer-A5.pdf");
  return doc;
}

buildCard();
buildFlyer();
"DONE";
