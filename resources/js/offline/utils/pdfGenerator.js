import jsPDF from 'jspdf'
import autoTable from 'jspdf-autotable'

// Función para cargar imágenes y firmas asíncronas de manera segura en modo offline
const loadImage = async (src) => {
  if (!src) return null
  return new Promise((resolve) => {
    const img = new Image()
    img.crossOrigin = 'anonymous'
    const timeout = setTimeout(() => {
      console.warn(`⏳ Tiempo de espera agotado para la imagen: ${src.substring(0, 40)}...`)
      resolve(null)
    }, 3000)

    img.onload = () => {
      clearTimeout(timeout)
      resolve(img)
    }
    img.onerror = () => {
      clearTimeout(timeout)
      resolve(null)
    }
    img.src = src
  })
}

// Auxiliares de formateo
const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  try {
    const date = new Date(dateString)
    return date.toLocaleDateString('es-ES', { day: '2-digit', month: '2-digit', year: 'numeric' })
  } catch (e) {
    return String(dateString)
  }
}

const formatDecimal = (value, decimals = 2) => {
  if (value === null || value === undefined || value === '') return 'N/A'
  const parsed = parseFloat(value)
  return isNaN(parsed) ? String(value) : parsed.toFixed(decimals)
}

const formatPercentage = (value) => {
  if (value === null || value === undefined || value === '') return '0%'
  const parsed = parseFloat(value)
  return isNaN(parsed) ? '0%' : `${parsed.toFixed(0)}%`
}

// Configuración de criterios de labores
const criteriosConfigGlobal = {
  labor_polinizacion: {
    titulo: "1. Polinización",
    tipo: 'checkbox',
    ponderacion: 33.3333,
    opciones: [
      { index: 1, texto: 'Realiza apertura de bráctea mayor al 80% de la flor' },
      { index: 2, texto: 'Se evidencian racimos con conformación mayor al 70%' },
      { index: 3, texto: 'Lleva registro de campo de la labor' }
    ]
  },
  limpieza_calle: {
    titulo: "2. Limpieza de calles",
    tipo: 'checkbox',
    ponderacion: 33.3333,
    opciones: [
      { index: 1, texto: 'Realiza corte de malezas en el área de la calle' },
      { index: 2, texto: 'El ancho de la calle permite la ejecución' },
      { index: 3, texto: 'El alto de la cobertura no supera los 20 cm' }
    ]
  },
  limpieza_plato: {
    titulo: "3. Limpieza de plato",
    tipo: 'checkbox',
    ponderacion: 33.3333,
    opciones: [
      { index: 1, texto: 'Ancho adecuado (1,5 a 2 m)' },
      { index: 2, texto: 'Libre de hojas y residuos' },
      { index: 3, texto: 'Se realiza recolección de pepa' }
    ]
  },
  poda: {
    titulo: "4. Poda",
    tipo: 'checkbox',
    ponderacion: 33.3333,
    opciones: [
      { index: 1, texto: 'Corte a no más de 4 cm del estípite' },
      { index: 2, texto: 'Cantidad adecuada de hojas' },
      { index: 3, texto: 'No menos de 36 hojas funcionales' }
    ]
  },
  fertilizacion: {
    titulo: "5. Fertilización y enmiendas",
    tipo: 'checkbox',
    ponderacion: 25.0,
    opciones: [
      { index: 1, texto: 'Plan según análisis' },
      { index: 2, texto: 'Realiza aplicación de enmiendas' },
      { index: 3, texto: 'Aplicación en forma y lugar correcto' },
      { index: 4, texto: 'Lleva registros' }
    ]
  },
  ubicacion_tusa_fibra: {
    titulo: "6. Ubicación de biomasa",
    tipo: 'checkbox',
    ponderacion: 33.3333,
    opciones: [
      { index: 1, texto: 'Lleva registros' },
      { index: 2, texto: 'Aplicación alrededor del plato' },
      { index: 3, texto: 'Distribución uniforme' }
    ]
  },
  ubicacion_hoja: {
    titulo: "7. Ubicación de la hoja",
    tipo: 'checkbox',
    ponderacion: 33.3333,
    opciones: [
      { index: 1, texto: 'Aprovechamiento materia orgánica' },
      { index: 2, texto: 'Ubicación en palera' },
      { index: 3, texto: 'Cortes y disposición adecuada' }
    ]
  },
  plantas_nectariferas: {
    titulo: "8. Plantas nectaríferas",
    tipo: 'checkbox',
    ponderacion: 33.3333,
    opciones: [
      { index: 1, texto: 'Área de producción' },
      { index: 2, texto: 'Plantas establecidas' },
      { index: 3, texto: 'Mantenimiento realizado' }
    ]
  },
  cobertura: {
    titulo: "9. Cobertura",
    tipo: 'checkbox',
    ponderacion: 33.3333,
    opciones: [
      { index: 1, texto: 'Cobertura establecida' },
      { index: 2, texto: 'Ubicación calle palera' },
      { index: 3, texto: 'No cuenta con cobertura' }
    ]
  },
  labor_cosecha: {
    titulo: "10. Labor de cosecha",
    tipo: 'checkbox',
    ponderacion: 20.0,
    opciones: [
      { index: 1, texto: 'Diligencia registros' },
      { index: 2, texto: 'Corte adecuado de hojas' },
      { index: 3, texto: 'Dispone hojas cortadas' },
      { index: 4, texto: 'Recolección de pepa' },
      { index: 5, texto: 'Recolección de todos los racimos' }
    ]
  },
  labor_recoleccion_fruta: {
    titulo: "11. Recolección de la fruta",
    tipo: 'select',
    opciones: [
      { index: 1, texto: 'Mismo día (100%)', valorPorcentaje: 100 },
      { index: 2, texto: '1 a 2 días después (50%)', valorPorcentaje: 50 },
      { index: 3, texto: '3 o más días (0%)', valorPorcentaje: 0 }
    ]
  },
  drenajes: {
    titulo: "12. Drenajes",
    tipo: 'checkbox',
    ponderacion: 33.3333,
    opciones: [
      { index: 1, texto: 'Cuenta con sistema de drenajes' },
      { index: 2, texto: 'Mantenimiento realizado' },
      { index: 3, texto: 'Cuenta con paso mular' }
    ]
  }
}

// Mapeo de nombres para mostrar en PDF
const nombresLaboresMapeo = {
  labor_polinizacion: "Polinización",
  limpieza_calle: "Limpieza de Calles",
  limpieza_plato: "Limpieza de Plato",
  poda: "Poda",
  fertilizacion: "Fertilización",
  ubicacion_tusa_fibra: "Ubicación Tusa/Fibra",
  ubicacion_hoja: "Ubicación Hoja",
  plantas_nectariferas: "Plantas Nectaríferas",
  cobertura: "Cobertura",
  labor_cosecha: "Labor Cosecha",
  labor_recoleccion_fruta: "Recolección Fruta",
  drenajes: "Drenajes"
}

export async function generarResumenPDF({ 
  areas = [],
  lotes = [],
  fertilizaciones = [],
  polinizaciones = [],
  sanidad = null,
  suelo = null,
  laboresCultivo = [],
  evaluacionesCosecha = [],
  cierreVisita = {},
  visitaInfo = {},
  criteriosConfig = null,
  headerImagePath = '/images/header.png',
  footerImagePath = '/images/footer.png'
}) {
  try {
    console.log('🔄 Iniciando generación del PDF...')
    const configCriterios = criteriosConfig || criteriosConfigGlobal

    const headerImg = await loadImage(headerImagePath)
    const footerImg = await loadImage(footerImagePath)
    
    const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4', compress: true })
    const pageWidth = doc.internal.pageSize.width
    const pageHeight = doc.internal.pageSize.height
    
    const headerHeight = 40
    const footerHeight = 22
    const margin = { left: 18, right: 18, top: headerHeight + 5, bottom: footerHeight + 8 }
    const contentWidth = pageWidth - margin.left - margin.right
    const contenidoMaxY = pageHeight - margin.bottom
    
    let y = margin.top
    let pageNum = 1
    
    const drawHeader = () => {
      if (headerImg) {
        try {
          doc.addImage(headerImg, 'PNG', 0, 0, pageWidth, headerHeight)
        } catch (e) {
          console.warn('No se pudo cargar el header:', e)
        }
      }
    }
    
    const drawFooter = () => {
      if (footerImg) {
        try {
          doc.addImage(footerImg, 'PNG', 0, pageHeight - footerHeight, pageWidth, footerHeight)
        } catch (e) {
          console.warn('No se pudo cargar el footer:', e)
        }
      }
      doc.setFontSize(8)
      doc.setFont('helvetica', 'normal')
      doc.setTextColor(113, 128, 150)
      doc.text(`Página ${pageNum}`, pageWidth - margin.right, pageHeight - 8, { align: 'right' })
    }
    
    const checkPageBreak = (neededHeight) => {
      if (y + neededHeight > contenidoMaxY) {
        doc.addPage()
        pageNum++
        y = margin.top
        drawHeader()
        drawFooter()
        return true
      }
      return false
    }

    const drawSectionTitle = (title, forceNewPage = false) => {
      if (forceNewPage) {
        doc.addPage()
        pageNum++
        y = margin.top
        drawHeader()
        drawFooter()
      } else {
        checkPageBreak(20)
      }
      y += 4
      doc.setFontSize(13)
      doc.setFont('helvetica', 'bold')
      doc.setTextColor(30, 70, 32)
      doc.text(String(title).toUpperCase(), margin.left, y)
      y += 3
      doc.setDrawColor(30, 70, 32)
      doc.setLineWidth(0.5)
      doc.line(margin.left, y, pageWidth - margin.right, y)
      y += 8
      doc.setTextColor(45, 55, 72)
    }

    // ==================== PÁGINA 1 ====================
    drawHeader()
    drawFooter()
    y = margin.top + 5
    
    // TÍTULO
    doc.setFontSize(16)
    doc.setFont('helvetica', 'bold')
    doc.setTextColor(30, 70, 32)
    doc.text('INFORME DE VISITA TÉCNICA', pageWidth / 2, y, { align: 'center' })
    y += 8

    // INTRODUCCIÓN - DECLARAR ANTES DE USAR
// ==================== INTRODUCCIÓN ====================
// ==================== INTRODUCCIÓN ====================
const introText = "Palmas Oleaginosas Bucarelia, en pro de seguir apoyando a sus proveedores de fruto en el fortalecimiento de ser productivos y sostenibles, ha decidido continuar en el año 2026, el convenio con el centro de investigación de Cenipalma, con el fin de generar un impacto positivo en los proveedores de racimo de fruto fresca (RFF) de la compañía. Este convenio tiene como finalidad aumentar la productividad de nuestros proveedores de RFF, basados en una agricultura sostenible y amigable con el medio ambiente. Con este objetivo se continúa con las visitas de acompañamiento técnico, agronómico, social y ambiental, brindando apoyo en las labores relacionadas con estos componentes; así mismo impulsar a los proveedores a la adopción de nuevas tecnologías en sus plantaciones, con el único de fin de alcanzar las metas propuestas y alcanzar la sostenibilidad de sus cultivos."

// USAR autoTable PARA EL TEXTO JUSTIFICADO
autoTable(doc, {
    startY: y,
    body: [[introText]],
    theme: 'plain',
    styles: {
        fontSize: 9.5,
        cellPadding: 0,
        textColor: [50, 50, 50],
        fontStyle: 'normal',
        valign: 'top',
        halign: 'justify',
        lineColor: [255, 255, 255],
        fillColor: [255, 255, 255]
    },
    columnStyles: {
        0: { cellWidth: 'auto' }
    },
    margin: { left: margin.left, right: margin.right }
})
y = doc.lastAutoTable.finalY + 10

    // ==================== TABLA PRINCIPAL ====================
    const pProv = visitaInfo?.proveedor?.proveedor_nombre || visitaInfo?.proveedor_nombre || 'N/A'
    const pPlan = visitaInfo?.plantacion?.nombre || visitaInfo?.plantacion_nombre || 'N/A'
    const pUbic = visitaInfo?.ubicacion || 'N/A'
    const pTecn = visitaInfo?.tecnico?.name || visitaInfo?.tecnico_nombre || 'N/A'
    const pFech = formatDate(visitaInfo?.fecha)

    autoTable(doc, {
      startY: y,
      head: [['PROVEEDOR', 'PLANTACIÓN', 'UBICACIÓN', 'TÉCNICO', 'FECHA']],
      body: [[String(pProv), String(pPlan), String(pUbic), String(pTecn), String(pFech)]],
      theme: 'grid',
      styles: { fontSize: 9, cellPadding: 4, fontStyle: 'bold' },
      headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },
      margin: { left: margin.left, right: margin.right }
    })
    y = doc.lastAutoTable.finalY + 12

    // ==================== INFORMACIÓN GENERAL DE LA FINCA ====================
    drawSectionTitle('INFORMACIÓN GENERAL DE LA FINCA')

    let loteBase = {}
    let loteNombre = 'N/A'

    if (lotes && lotes.length > 0) {
      const loteEncontrado = lotes[0]
      loteBase = loteEncontrado.formData || loteEncontrado
      loteNombre = loteBase.nombre || loteEncontrado.nombre || 'N/A'
    }

    let totalHaProduccion = 0
    let totalHaDesarrollo = 0
    let totalPalmasProduccion = 0
    let totalPalmasDesarrollo = 0

    if (areas && areas.length > 0) {
      areas.forEach(area => {
        if (area.estado === 'produccion') {
          totalHaProduccion += parseFloat(area.area_palmas_produccion_hectareas) || 0
          totalPalmasProduccion += parseInt(area.numero_palmas_produccion) || 0
        }
        if (area.estado === 'desarrollo') {
          totalHaDesarrollo += parseFloat(area.area_palmas_desarrollo_hectareas) || 0
          totalPalmasDesarrollo += parseInt(area.numero_palmas_desarrollo) || 0
        }
      })
    }

    const haProduccionTotal = (parseFloat(loteBase.ha_produccion_total) || 0) + totalHaProduccion
    const haDesarrolloTotal = (parseFloat(loteBase.ha_desarrollo_total) || 0) + totalHaDesarrollo
    const palmasProduccionTotal = (parseInt(loteBase.palmas_produccion_total) || 0) + totalPalmasProduccion
    const palmasDesarrolloTotal = (parseInt(loteBase.palmas_desarrollo_total) || 0) + totalPalmasDesarrollo
    const areaTotal = haProduccionTotal + haDesarrolloTotal

    doc.setFont('helvetica', 'bold').setFontSize(10)
    doc.setTextColor(30, 70, 32)
    doc.text(`Lote: ${String(loteNombre).toUpperCase()}`, margin.left, y)
    y += 6

    const loteInfoData = [
      ['Área Total', `${formatDecimal(areaTotal)} Ha`, ''],
      ['Ciclos Cosecha', loteBase.ciclos_cosecha || 'N/A', ''],
      ['Prod. Mensual', `${loteBase.produccion_mensual || 'N/A'} Ton`, ''],
      ['Palmas Prod.', palmasProduccionTotal || 'N/A', ''],
      ['Hectareas Producción', `${formatDecimal(haProduccionTotal)} Ha`, ''],
      ['Hectareas Desarrollo', `${formatDecimal(haDesarrolloTotal)} Ha`, ''],
      ['Palmas Des.', palmasDesarrolloTotal || 'N/A', ''],
      ['Plantación ID', loteBase.plantacion_id || 'N/A', '']
    ]

    autoTable(doc, {
      startY: y,
      body: loteInfoData,
      theme: 'grid',
      styles: { fontSize: 9, cellPadding: 3 },
      columnStyles: { 
        0: { fontStyle: 'bold', width: 50, fillColor: [245, 247, 250] },
        1: { width: 65 },
        2: { width: 35 }
      },
      margin: { left: margin.left, right: margin.right }
    })
    y = doc.lastAutoTable.finalY + 12

    // ==================== REGISTRO DE ÁREAS EVALUADAS ====================
    drawSectionTitle('REGISTRO DE ÁREAS EVALUADAS', true)
    
    areas.forEach((area, idx) => {
      const esProduccion = area.estado === 'produccion'
      const areaHa = esProduccion ? area.area_palmas_produccion_hectareas : area.area_palmas_desarrollo_hectareas
      const numPalmas = esProduccion ? area.numero_palmas_produccion : area.numero_palmas_desarrollo
      
      doc.setFont('helvetica', 'bold').setFontSize(11)
      doc.setTextColor(30, 70, 32)
      doc.text(`Área #${idx + 1} — ${area.variedad || 'N/A'}`, margin.left, y)
      y += 6

      const areaData = [
        ['Variedad', area.variedad || 'N/A', ''],
        ['Material', area.material || 'N/A', ''],
   
        ['Estado', esProduccion ? 'Producción' : 'Desarrollo', ''],
        ['Año Siembra', area.anio_siembra || 'N/A', ''],
        ['Área Producción (Hectareas)', formatDecimal(areaHa), 'ha'],
        ['N° Palmas Producción', numPalmas || 'N/A', ''],
        ['Aplica Underplanting', area.aplica_orden_plantis ? 'Sí' : 'No', ''],
        ['N° Plantas Underplanting', area.numero_plantas_orden_plantis || 'N/A', '']
      ]

      autoTable(doc, {
        startY: y,
        body: areaData,
        theme: 'grid',
        styles: { fontSize: 8.5, cellPadding: 2.5 },
        columnStyles: { 
          0: { fontStyle: 'bold', width: 45, fillColor: [245, 247, 250] },
          1: { width: 55 },
          2: { width: 35 }
        },
        margin: { left: margin.left, right: margin.right }
      })
      y = doc.lastAutoTable.finalY + 6
    })

// ==================== NUTRICIÓN ====================
if (fertilizaciones && fertilizaciones.length > 0) {
    drawSectionTitle('NUTRICIÓN EN EL CULTIVO DE PALMA DE ACEITE', true)
    
    const textoNutricion = "En el cultivo de palma de aceite, uno de los componentes más importantes es la nutrición, ya que de ello depende directamente la sostenibilidad productiva del cultivo a corto, mediano y largo plazo. Para alcanzar las metas y rendimientos esperados en producción, es necesario realizar y dar cumplimiento al plan de nutrición. De esta manera también fortalecemos la tolerancia del cultivo a diversos ataques relacionados con plagas y enfermedades y o factores climáticos."
    
    autoTable(doc, {
        startY: y,
        body: [[textoNutricion]],
        theme: 'plain',
        styles: {
            fontSize: 9.5,
            cellPadding: 0,
            textColor: [50, 50, 50],
            fontStyle: 'normal',
            valign: 'top',
            halign: 'justify',
            lineColor: [255, 255, 255],
            fillColor: [255, 255, 255]
        },
        columnStyles: {
            0: { cellWidth: 'auto' }
        },
        margin: { left: margin.left, right: margin.right }
    })
    y = doc.lastAutoTable.finalY + 10

      doc.setFont('helvetica', 'bold').setFontSize(10.5)
      doc.setTextColor(30, 70, 32)
      doc.text('4.1. FERTILIZACIONES APLICADAS', margin.left, y)
      y += 6

      fertilizaciones.forEach((fert, idx) => {
        const fechaDiagnostico = formatDate(fert.fecha_fertilizacion)
        doc.setFont('helvetica', 'bold').setFontSize(9)
        doc.setTextColor(45, 55, 72)
        doc.text(`Aplicación #${idx + 1} — Diagnóstico: ${fechaDiagnostico}`, margin.left, y)
        y += 5

        const fertData = fert.fertilizantes || []
        const tableBody = fertData.map(item => [
          item.nombre || 'N/A',
          item.cantidad || 'N/A',
          item.unidad_medida || 'N/A',
          formatDate(item.fecha_aplicacion) || 'N/A'
        ])

        if (tableBody.length > 0) {
          autoTable(doc, {
            startY: y,
            head: [['FERTILIZANTE', 'CANTIDAD', 'UNIDAD', 'FECHA APLICACIÓN']],
            body: tableBody,
            theme: 'grid',
            headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },
            styles: { fontSize: 8.5, cellPadding: 3 },
            margin: { left: margin.left, right: margin.right }
          })
          y = doc.lastAutoTable.finalY + 6
        }
      })
    }

    // ==================== POLINIZACIONES ====================
    if (polinizaciones && polinizaciones.length > 0) {
      drawSectionTitle('COMPONENTE DE POLINIZACIONES REALIZADAS', true)
      
      const poli = polinizaciones[0] || {}
      const poliData = [
        ['Fecha de Muestreo', formatDate(poli.fecha)],
        ['N° Pases Realizados', poli.n_pases || 'N/A'],
        ['Ciclos de Ronda', poli.ciclos_ronda || 'N/A'],
        ['Inductor (ANA)', `${poli.ana || 'N/A'} (${poli.tipo_ana || 'N/A'})`],
        ['Mezcla con Talco', `${poli.talco || 'N/A'} kg`]
      ]

      autoTable(doc, {
        startY: y,
        body: poliData,
        theme: 'grid',
        styles: { fontSize: 9, cellPadding: 3.5 },
        columnStyles: { 0: { fontStyle: 'bold', width: 50, fillColor: [245, 247, 250] } },
        margin: { left: margin.left, right: margin.right }
      })
      y = doc.lastAutoTable.finalY + 12
    }

    // ==================== SANIDAD ====================
    if (sanidad) {
      drawSectionTitle('ESTADO SANITARIO Y ALERTAS FITOSANITARIAS', true)
      
      const censoData = [
        ['Censo de enfermedades ejecutado', sanidad.censo_enfermedades ? 'Sí' : 'No'],
        ['Ciclos lectura enfermedades', sanidad.ciclos_lectura_enfermedades || 'N/A'],
        ['Ciclos lectura plagas', sanidad.ciclos_lectura_plagas || 'N/A'],
        ['Otros Hallazgos', sanidad.otros || 'N/A']
      ]

      autoTable(doc, {
        startY: y,
        body: censoData,
        theme: 'grid',
        styles: { fontSize: 9, cellPadding: 3 },
        columnStyles: { 0: { fontStyle: 'bold', width: 50, fillColor: [245, 247, 250] } },
        margin: { left: margin.left, right: margin.right }
      })
      y = doc.lastAutoTable.finalY + 6

      if (sanidad.enfermedades && sanidad.enfermedades.length > 0) {
        doc.setFont('helvetica', 'bold').setFontSize(10)
        doc.setTextColor(30, 70, 32)
        doc.text('Enfermedades Detectadas Dinámicas:', margin.left, y)
        y += 5

        const enfData = sanidad.enfermedades.map(enf => [
          enf.nombre || 'N/A',
          `${enf.estado || '0'}%`,
          enf.observacion || '-'
        ])

        autoTable(doc, {
          startY: y,
          head: [['NOMBRE CIENTÍFICO / COMÚN', 'INCIDENCIA ESTADO (%)', 'OBSERVACIÓN']],
          body: enfData,
          theme: 'grid',
          headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },
          styles: { fontSize: 8.5, cellPadding: 2.5 },
          margin: { left: margin.left, right: margin.right }
        })
        y = doc.lastAutoTable.finalY + 6
      }

      if (sanidad.plagas && sanidad.plagas.length > 0) {
        doc.setFont('helvetica', 'bold').setFontSize(10)
        doc.setTextColor(30, 70, 32)
        doc.text('Plagas Detectadas Dinámicas:', margin.left, y)
        y += 5

        const plagasData = sanidad.plagas.map(plaga => [
          plaga.nombre || 'N/A',
          plaga.estado || 'N/A',
          plaga.instar || 'N/A'
        ])

        autoTable(doc, {
          startY: y,
          head: [['NOMBRE PLAGA', 'NIVEL MACROSCÓPICO', 'ESTADO DE DESARROLLO (INSTAR)']],
          body: plagasData,
          theme: 'grid',
          headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },
          styles: { fontSize: 8.5, cellPadding: 2.5 },
          margin: { left: margin.left, right: margin.right }
        })
        y = doc.lastAutoTable.finalY + 6
      }

      if (sanidad.trampas && sanidad.trampas.length > 0) {
        doc.setFont('helvetica', 'bold').setFontSize(10)
        doc.setTextColor(30, 70, 32)
        doc.text('Monitoreo Crítico: Trampas de Rhynchophorus palmarum:', margin.left, y)
        y += 5

        const trampasData = sanidad.trampas.map(trampa => [
          trampa.ciclos || 'N/A',
          trampa.machos || '0',
          trampa.hembras || '0'
        ])

        autoTable(doc, {
          startY: y,
          head: [['CICLOS DE LECTURA', 'MACHOS CAPTURADOS', 'HEMBRAS CAPTURADAS']],
          body: trampasData,
          theme: 'grid',
          headStyles: { fillColor: [30, 70, 32], textColor: [255, 255, 255] },
          styles: { fontSize: 8.5, cellPadding: 2.5 },
          margin: { left: margin.left, right: margin.right }
        })
        y = doc.lastAutoTable.finalY + 6
      }

      if (sanidad.observaciones) {
        doc.setFont('helvetica', 'bold').setFontSize(10)
        doc.setTextColor(30, 70, 32)
        doc.text('Anotaciones Técnicas de Sanidad:', margin.left, y)
        y += 5
        
        const obsLinesSanidad = doc.splitTextToSize(sanidad.observaciones, pageWidth - margin.left - margin.right - 4)
        doc.setFont('helvetica', 'normal')
        doc.setFontSize(9)
        doc.setTextColor(50, 50, 50)
        obsLinesSanidad.forEach((line, index) => {
          const lineY = y + (index * 4.8)
          doc.text(line, margin.left + 2, lineY, { align: 'justify' })
        })
        y += (obsLinesSanidad.length * 4.8) + 10
      }
    }

    // ==================== EVALUACIÓN DE LABORES DE CULTIVO ====================
    if (laboresCultivo && laboresCultivo.length > 0) {
      drawSectionTitle('EVALUACIÓN DE LABORES DE CULTIVO', true)
      
      laboresCultivo.forEach((labor, idxL) => {
        const lFormData = labor.formData || labor
        const lDetalles = labor.data?.detalles || lFormData.detalles || {}
        const lPorcentajes = labor.data?.porcentajes || lFormData.porcentajes || {}
        
        let loteNombreVisual = lFormData.lote || labor.lote || `Lote #${idxL + 1}`
        let tipoPlanta = labor.data?.tipo_planta || lFormData.tipo_planta || 'N/A'

        checkPageBreak(10)
        doc.setFillColor(230, 242, 233)
        doc.rect(margin.left, y - 2, contentWidth, 8, 'F')
        doc.setFont('helvetica', 'bold').setFontSize(10)
        doc.setTextColor(30, 70, 32)
        doc.text(`Registro #${idxL + 1} | Lote: ${String(loteNombreVisual).toUpperCase()}`, margin.left + 4, y + 4)
        doc.text(`Planta: ${String(tipoPlanta)}`, margin.left + contentWidth - 45, y + 4)
        y += 10

        Object.keys(configCriterios).forEach((keyLabor) => {
          const nombreVisualLabor = nombresLaboresMapeo[keyLabor] || keyLabor
          const porcentajeCumplimiento = lPorcentajes[keyLabor] !== undefined ? lPorcentajes[keyLabor] : '0'
          const opcionesLabor = configCriterios[keyLabor]?.opciones || []
          
          checkPageBreak(8)
          
          doc.setFillColor(245, 247, 250)
          doc.rect(margin.left, y - 2, contentWidth, 7, 'F')
          doc.setFont('helvetica', 'bold').setFontSize(9)
          doc.setTextColor(30, 70, 32)
          doc.text(`${nombreVisualLabor}`, margin.left + 3, y + 3)
          doc.setTextColor(46, 125, 50)
          doc.text(`${formatPercentage(porcentajeCumplimiento)}`, pageWidth - margin.right - 4, y + 3, { align: 'right' })
          y += 8

          const respuestasUsuario = lDetalles[keyLabor] || {}
          
          opcionesLabor.forEach((opcion) => {
            const textoPregunta = opcion.texto || 'Criterio técnico'
            
            const cumple = respuestasUsuario[opcion.index] === true || 
                           respuestasUsuario[opcion.index] === 'true' || 
                           respuestasUsuario[String(opcion.index)] === true ||
                           respuestasUsuario[String(opcion.index)] === 'true'

            checkPageBreak(5)
            doc.setFont('helvetica', 'bold').setFontSize(8)
            if (cumple) {
              doc.setTextColor(46, 125, 50)
              doc.text('[X] Cumple', margin.left + 4, y)
            } else {
              doc.setTextColor(198, 40, 40)
              doc.text('[ ] No Cumple', margin.left + 4, y)
            }

            doc.setFont('helvetica', 'normal')
            doc.setTextColor(45, 55, 72)
            const splitPregunta = doc.splitTextToSize(String(textoPregunta), contentWidth - 32)
            doc.text(splitPregunta, margin.left + 28, y)
            y += (splitPregunta.length * 4) + 1.5
          })
          y += 3
        })
      })
    }

    // ==================== AUDITORÍA DE CALIDAD DE COSECHA ====================
    if (evaluacionesCosecha && evaluacionesCosecha.length > 0) {
      drawSectionTitle('AUDITORÍA DE CALIDAD DE COSECHA EN CAMPO', true)
      
      evaluacionesCosecha.forEach((evalC, idx) => {
        const variedad = evalC.variedad_fruto || 'N/A'
        const muestra = evalC.cantidad_racimos || '0'
        
        doc.setFont('helvetica', 'bold').setFontSize(10.5)
        doc.setTextColor(30, 70, 32)
        doc.text(`Evaluación #${idx + 1}`, margin.left, y)
        y += 5

        const cosechaData = [
          ['Variedad del Fruto Evaluado', variedad],
          ['Muestra (Cantidad de Racimos)', `${muestra} uds`],
          ['Porcentaje de Racimos Verdes', formatPercentage(evalC.verde)],
          ['Porcentaje de Racimos Maduros', `${formatPercentage(evalC.maduro)} (Óptimo)`],
          ['Porcentaje Sobre-maduros', formatPercentage(evalC.sobremaduro)],
          ['Frecuencia Pedúnculo Largo', formatPercentage(evalC.pedunculo)],
          ['Conformación Estructural Racimo', evalC.conformacion || 'N/A'],
          ['Comentarios del Evaluador de Cosecha', evalC.observaciones || 'Ninguna']
        ]

        autoTable(doc, {
          startY: y,
          body: cosechaData,
          theme: 'grid',
          styles: { fontSize: 8.5, cellPadding: 2.5 },
          columnStyles: { 0: { fontStyle: 'bold', width: 55, fillColor: [245, 247, 250] } },
          margin: { left: margin.left, right: margin.right }
        })
        y = doc.lastAutoTable.finalY + 8
      })
    }

    // ==================== DESCRIPCIÓN DE LA VISITA ====================
// ==================== DESCRIPCIÓN DE LA VISITA ====================
const descText = cierreVisita?.observaciones_finales || 
                `Se realizó un recorrido de campo el ${formatDate(visitaInfo?.fecha)}, en compañía del administrador y representantes de la unidad de asistencia. La visita se realizó en la plantación ${visitaInfo?.plantacion?.nombre || 'N/A'} con el objetivo de hacer un diagnóstico de las labores del cultivo relacionadas con la cosecha, labores de mantenimiento, y sanidad del cultivo.`

drawSectionTitle('DESCRIPCIÓN DE LA VISITA', true)

autoTable(doc, {
    startY: y,
    body: [[descText]],
    theme: 'plain',
    styles: {
        fontSize: 9.5,
        cellPadding: 0,
        textColor: [50, 50, 50],
        fontStyle: 'normal',
        valign: 'top',
        halign: 'justify',
        lineColor: [255, 255, 255],
        fillColor: [255, 255, 255]
    },
    columnStyles: {
        0: { cellWidth: 'auto' }
    },
    margin: { left: margin.left, right: margin.right }
})
y = doc.lastAutoTable.finalY + 12

// ==================== OBSERVACIONES FINALES ====================
const obsText = cierreVisita?.observaciones_finales || 'Sin observaciones registradas.'
drawSectionTitle('OBSERVACIONES FINALES')

autoTable(doc, {
    startY: y,
    body: [[obsText]],
    theme: 'plain',
    styles: {
        fontSize: 9.5,
        cellPadding: 0,
        textColor: [50, 50, 50],
        fontStyle: 'normal',
        valign: 'top',
        halign: 'justify',
        lineColor: [255, 255, 255],
        fillColor: [255, 255, 255]
    },
    columnStyles: {
        0: { cellWidth: 'auto' }
    },
    margin: { left: margin.left, right: margin.right }
})
y = doc.lastAutoTable.finalY + 12

// ==================== RECOMENDACIONES TÉCNICAS ====================
let recsText = 'Sin recomendaciones registradas.'
if (cierreVisita && cierreVisita.recomendaciones) {
    if (typeof cierreVisita.recomendaciones === 'object') {
        recsText = cierreVisita.recomendaciones.recomendaciones || cierreVisita.recomendaciones.texto || JSON.stringify(cierreVisita.recomendaciones)
    } else {
        recsText = String(cierreVisita.recomendaciones)
    }
}

drawSectionTitle('RECOMENDACIONES TÉCNICAS')

autoTable(doc, {
    startY: y,
    body: [[recsText]],
    theme: 'plain',
    styles: {
        fontSize: 9.5,
        cellPadding: 0,
        textColor: [50, 50, 50],
        fontStyle: 'normal',
        valign: 'top',
        halign: 'justify',
        lineColor: [255, 255, 255],
        fillColor: [255, 255, 255]
    },
    columnStyles: {
        0: { cellWidth: 'auto' }
    },
    margin: { left: margin.left, right: margin.right }
})
y = doc.lastAutoTable.finalY + 15
    
    // ==================== IMÁGENES FINALES ====================
    const imagenes = cierreVisita?.imagenes || []
    
    if (imagenes && imagenes.length > 0) {
      drawSectionTitle('REGISTRO FOTOGRÁFICO', true)
      
      for (let index = 0; index < imagenes.length; index++) {
        const item = imagenes[index]
        const imgSrc = item?.url || item?.base64 || item
        const imgDesc = item?.descripcion || `Foto de evidencia técnica #${index + 1}`
        
        if (imgSrc && typeof imgSrc === 'string' && imgSrc.length > 10) {
          try {
            const imgLoaded = await loadImage(imgSrc)
            if (imgLoaded) {
              const imgWidth = 75
              const imgHeight = 58
              const col = index % 2
              const xPos = margin.left + (col * (imgWidth + 12))
              
              if (col === 0) {
                checkPageBreak(imgHeight + 30)
              }
              
              doc.setDrawColor(200, 200, 200)
              doc.setLineWidth(0.3)
              doc.rect(xPos - 2, y - 2, imgWidth + 4, imgHeight + 18)
              
              try {
                doc.addImage(imgLoaded, 'JPEG', xPos, y, imgWidth, imgHeight)
                doc.setFont('helvetica', 'bold').setFontSize(8)
                doc.setTextColor(60, 60, 60)
                const descSplit = doc.splitTextToSize(imgDesc, imgWidth)
                doc.text(descSplit, xPos, y + imgHeight + 5)
                
                if (col === 1 || index === imagenes.length - 1) {
                  y += imgHeight + 22
                }
              } catch (err) {
                console.warn("No se pudo insertar la imagen en el PDF:", err)
              }
            }
          } catch (e) {
            console.warn("Error al cargar imagen:", e)
          }
        }
      }
    }

    // ==================== FIRMAS ====================
    drawSectionTitle('VALIDACIÓN Y CONFORMIDAD DEL REPORTE', true)
    y += 10

    doc.setDrawColor(100, 100, 100)
    doc.setLineWidth(0.4)
    const lineW = 55
    const xFirma1 = margin.left
    const xFirma2 = margin.left + (contentWidth / 2) - (lineW / 2)
    const xFirma3 = pageWidth - margin.right - lineW

    // FIRMA 1 - TÉCNICO RESPONSABLE
    const fTecnicoSrc = cierreVisita?.firma_responsable || visitaInfo?.firma_tecnico
    if (fTecnicoSrc) {
      const imgT = await loadImage(fTecnicoSrc)
      if (imgT) {
        try {
          doc.addImage(imgT, 'PNG', xFirma1 + 5, y - 20, lineW - 10, 18)
        } catch (e) {}
      }
    }
    doc.line(xFirma1, y, xFirma1 + lineW, y)
    y += 5
    doc.setFont('helvetica', 'bold').setFontSize(9)
    doc.setTextColor(60, 60, 60)
    doc.text('TÉCNICO RESPONSABLE', xFirma1 + (lineW / 2), y, { align: 'center' })
    y += 14

    // FIRMA 2 - REPRESENTANTE FINCA
    const fProveedorSrc = cierreVisita?.firma_recibe || visitaInfo?.firma_proveedor
    if (fProveedorSrc) {
      const imgP = await loadImage(fProveedorSrc)
      if (imgP) {
        try {
          doc.addImage(imgP, 'PNG', xFirma2 + 5, y - 20, lineW - 10, 18)
        } catch (e) {}
      }
    }
    doc.line(xFirma2, y, xFirma2 + lineW, y)
    y += 5
    doc.text('REPRESENTANTE FINCA', xFirma2 + (lineW / 2), y, { align: 'center' })
    y += 14

    // FIRMA 3 - TESTIGO AUTORIZADO
    const fTestigoSrc = cierreVisita?.firma_testigo
    if (fTestigoSrc) {
      const imgTest = await loadImage(fTestigoSrc)
      if (imgTest) {
        try {
          doc.addImage(imgTest, 'PNG', xFirma3 + 5, y - 20, lineW - 10, 18)
        } catch (e) {}
      }
    }
    doc.line(xFirma3, y, xFirma3 + lineW, y)
    y += 5
    doc.text('TESTIGO AUTORIZADO', xFirma3 + (lineW / 2), y, { align: 'center' })

    // ==================== FINALIZAR PDF ====================
    const totalPages = doc.internal.getNumberOfPages()
    for (let i = 1; i <= totalPages; i++) {
      doc.setPage(i)
      drawFooter()
    }
    
    const nombreArchivo = `Informe_Visita_${String(visitaInfo?.plantacion?.nombre || 'finca').trim().replace(/\s+/g, '_')}.pdf`
    doc.save(nombreArchivo)
    console.log('✅ PDF generado exitosamente')
    return true

  } catch (error) {
    console.error('❌ Error general en pdfGenerator.js:', error)
    throw error
  }
}